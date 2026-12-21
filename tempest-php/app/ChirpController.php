<?php

declare(strict_types=1);

namespace App;

use Tempest\Database\Database;
use Tempest\Database\Query;
use Tempest\Http\Request;
use Tempest\Http\Responses\Json;
use Tempest\Http\Status;
use Tempest\Router\Get;
use Tempest\Router\Post;
use Tempest\Router\PreventCrossSiteRequestsMiddleware;

use function Tempest\Database\query;

/**
 * Every endpoint runs several statements, as an application's does:
 *
 *   GET  /api/v1/chirps             the count, the page, the page's authors                     3 SELECTs
 *   GET  /api/v1/chirps/{id}        the chirp, its author, how many chirps the author has       3 SELECTs
 *   POST /api/v1/chirps/{id}/likes  one more like (an atomic UPDATE), then the chirp as above   1 UPDATE, 3 SELECTs
 *
 * BENCHMARK_HYDRATION=object maps the rows to the Chirp and Author models; anything else reads arrays through the
 * query builder.
 */
final readonly class ChirpController
{
    private const CHIRP_FIELDS = ['id', 'text', 'likes', 'author_id', 'created_at', 'updated_at'];
    private const AUTHOR_FIELDS = ['id', 'username', 'created_at', 'updated_at'];

    public function __construct(
        private Database $database,
    ) {}

    #[Get('/api/v1/chirps')]
    public function index(Request $request): Json
    {
        $page = max(1, (int) ($request->query['page'] ?? 1));
        $orm = getenv('BENCHMARK_HYDRATION') === 'object';
        $offset = ($page - 1) * 50;
        if ($orm) {
            $total = query(Chirp::class)->count()->execute();
            /** @var list<Chirp> $rows */
            $rows = query(Chirp::class)->select()->orderByRaw('chirps.id DESC')->offset($offset)->limit(50)->all();
            if ($rows !== []) {
                // The page's authors in one query, given to the chirps that refer to them.
                $authors = [];
                $ids = array_values(array_unique(array_map(static fn (Chirp $chirp): int => $chirp->author_id, $rows)));
                foreach (query(Author::class)->select()->whereIn('id', $ids)->all() as $author) {
                    $authors[(int) $author->id->value] = $author;
                }
                foreach ($rows as $chirp) {
                    $chirp->author = $authors[$chirp->author_id];
                }
            }
            $data = array_map(self::serializeModel(...), $rows);
        } else {
            $total = query('chirps')->count()->execute();
            $rows = $this->database->fetch(query('chirps')->select(...self::CHIRP_FIELDS)->orderByRaw('id DESC')->offset($offset)->limit(50));
            $authors = [];
            if ($rows !== []) {
                $ids = array_values(array_unique(array_map(static fn (array $row): int => (int) $row['author_id'], $rows)));
                foreach ($this->database->fetch(query('authors')->select(...self::AUTHOR_FIELDS)->whereIn('id', $ids)) as $author) {
                    $authors[(int) $author['id']] = $author;
                }
            }
            $data = array_map(static fn (array $row): array => self::serializeRow($row, $authors[(int) $row['author_id']]), $rows);
        }
        $last = max(1, (int) ceil($total / 50));
        $path = '/api/v1/chirps';
        $url = static fn (int $number): string => $path . '?page=' . $number;
        $links = [['url' => $page > 1 ? $url($page - 1) : null, 'label' => '&laquo; Previous', 'page' => $page > 1 ? $page - 1 : null, 'active' => false]];
        for ($i = 1; $i <= $last; $i++) {
            $links[] = ['url' => $url($i), 'label' => (string) $i, 'page' => $i, 'active' => $i === $page];
        }
        $links[] = ['url' => $page < $last ? $url($page + 1) : null, 'label' => 'Next &raquo;', 'page' => $page < $last ? $page + 1 : null, 'active' => false];

        return new Json([
            'current_page' => $page,
            'data' => $data,
            'first_page_url' => $url(1),
            'from' => $rows ? (($page - 1) * 50) + 1 : null,
            'last_page' => $last,
            'last_page_url' => $url($last),
            'links' => $links,
            'next_page_url' => $page < $last ? $url($page + 1) : null,
            'path' => $path,
            'per_page' => 50,
            'prev_page_url' => $page > 1 ? $url($page - 1) : null,
            'to' => $rows ? (($page - 1) * 50) + count($rows) : null,
            'total' => $total,
        ]);
    }

    #[Get('/api/v1/chirps/{id}')]
    public function show(int $id): Json
    {
        if (getenv('BENCHMARK_HYDRATION') === 'object') {
            /** @var Chirp|null $chirp */
            $chirp = query(Chirp::class)->select()->where('chirps.id = ?', $id)->first();
            if ($chirp === null) {
                return self::notFound();
            }
            $chirp->author = query(Author::class)->select()->where('authors.id = ?', $chirp->author_id)->first();
            $data = self::serializeModel($chirp);
            $data['author']['chirps_count'] = query(Chirp::class)->count()->where('chirps.author_id = ?', $chirp->author_id)->execute();
        } else {
            $row = $this->database->fetchFirst(query('chirps')->select(...self::CHIRP_FIELDS)->where('id = ?', $id));
            if ($row === null) {
                return self::notFound();
            }
            $author = $this->database->fetchFirst(query('authors')->select(...self::AUTHOR_FIELDS)->where('id = ?', $row['author_id']));
            $data = self::serializeRow($row, $author);
            $data['author']['chirps_count'] = query('chirps')->count()->where('author_id = ?', $row['author_id'])->execute();
        }

        return new Json($data);
    }

    // An API for any client: Tempest would otherwise refuse a POST that carries no Sec-Fetch-Site header.
    #[Post('/api/v1/chirps/{id}/likes', without: [PreventCrossSiteRequestsMiddleware::class])]
    public function like(int $id): Json
    {
        // Counted in the database, so two requests at once never lose a like. Tempest's update builder binds
        // values only, so both modes send this statement; a chirp that does not exist is found out by show().
        $this->database->execute(new Query('UPDATE chirps SET likes = likes + 1 WHERE id = ?', [$id]));

        return $this->show($id);
    }

    private static function notFound(): Json
    {
        return new Json(['message' => 'Not found'], Status::NOT_FOUND);
    }

    private static function serializeModel(Chirp $chirp): array
    {
        return [
            'id' => (int) $chirp->id->value,
            'text' => $chirp->text,
            'likes' => $chirp->likes,
            'author_id' => $chirp->author_id,
            'created_at' => self::timestamp($chirp->created_at),
            'updated_at' => self::timestamp($chirp->updated_at),
            'author' => [
                'id' => (int) $chirp->author->id->value,
                'username' => $chirp->author->username,
                'created_at' => self::timestamp($chirp->author->created_at),
                'updated_at' => self::timestamp($chirp->author->updated_at),
            ],
        ];
    }

    private static function serializeRow(array $row, array $author): array
    {
        return [
            'id' => (int) $row['id'],
            'text' => $row['text'],
            'likes' => (int) $row['likes'],
            'author_id' => (int) $row['author_id'],
            'created_at' => self::timestamp($row['created_at']),
            'updated_at' => self::timestamp($row['updated_at']),
            'author' => [
                'id' => (int) $author['id'],
                'username' => $author['username'],
                'created_at' => self::timestamp($author['created_at']),
                'updated_at' => self::timestamp($author['updated_at']),
            ],
        ];
    }

    private static function timestamp(?string $timestamp): ?string
    {
        return $timestamp === null ? null : str_replace(' ', 'T', $timestamp) . '.000000Z';
    }
}
