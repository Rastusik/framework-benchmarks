<?php

declare(strict_types=1);

namespace app\controller;

use app\model\Chirp;
use Cycle\Database\Injection\Expression;
use Cycle\ORM\Select\Options\JoinableLoadOptions;
use Cycle\ORM\Select\Options\LoadMethod;
use KLobanov\CycleOrm\Cycle;
use support\Request;
use support\Response;

/**
 * Every endpoint runs several statements, as an application's does:
 *
 *   GET  /api/v1/chirps             the count, the page, the page's authors                     3 SELECTs
 *   GET  /api/v1/chirps/{id}        the chirp, its author, how many chirps the author has       3 SELECTs
 *   POST /api/v1/chirps/{id}/likes  one more like (an atomic UPDATE), then the chirp as above   1 UPDATE, 3 SELECTs
 *
 * BENCHMARK_HYDRATION says how: object hydrates Cycle ORM entities, scalar sends SQL through Cycle's database layer.
 */
final class ChirpController
{
    private const PER_PAGE = 50;
    private const CHIRP_SQL = 'SELECT id, text, likes, author_id, created_at, updated_at FROM chirps';
    private const AUTHOR_SQL = 'SELECT id, username, created_at, updated_at FROM authors';

    private readonly string $hydration;

    public function __construct()
    {
        $this->hydration = $hydration = getenv('BENCHMARK_HYDRATION') ?: 'object';
        if (!in_array($hydration, ['object', 'scalar'], true)) {
            throw new \InvalidArgumentException('BENCHMARK_HYDRATION must be object or scalar.');
        }
    }

    public function index(Request $request): Response
    {
        $page = max(1, (int) $request->get('page', 1));
        $total = $this->count();
        $last = max(1, (int) ceil($total / self::PER_PAGE));
        $data = $this->hydration === 'scalar'
            ? $this->scalarRows(($page - 1) * self::PER_PAGE)
            : array_map(static fn (Chirp $chirp): array => $chirp->toArray(), $this->entityRows(($page - 1) * self::PER_PAGE));

        $path = '/api/v1/chirps';
        $url = static fn (int $number): string => $path . '?page=' . $number;
        $links = [['url' => $page > 1 ? $url($page - 1) : null, 'label' => '&laquo; Previous', 'active' => false]];
        for ($i = 1; $i <= $last; $i++) {
            $links[] = ['url' => $url($i), 'label' => (string) $i, 'active' => $i === $page];
        }
        $links[] = ['url' => $page < $last ? $url($page + 1) : null, 'label' => 'Next &raquo;', 'active' => false];

        return json([
            'current_page' => $page,
            'data' => $data,
            'first_page_url' => $url(1),
            'from' => $data ? ($page - 1) * self::PER_PAGE + 1 : null,
            'last_page' => $last,
            'last_page_url' => $url($last),
            'links' => $links,
            'next_page_url' => $page < $last ? $url($page + 1) : null,
            'path' => $path,
            'per_page' => self::PER_PAGE,
            'prev_page_url' => $page > 1 ? $url($page - 1) : null,
            'to' => $data ? ($page - 1) * self::PER_PAGE + count($data) : null,
            'total' => $total,
        ]);
    }

    public function show(Request $request, int $id): Response
    {
        if ($this->hydration === 'scalar') {
            $database = Cycle::database();
            $chirp = $database->query(self::CHIRP_SQL . ' WHERE id = ?', [$id])->fetchAll()[0] ?? null;
            if ($chirp === null) {
                return self::notFound();
            }
            $author = $database->query(self::AUTHOR_SQL . ' WHERE id = ?', [$chirp['author_id']])->fetchAll()[0];
            $data = self::serializeRow($chirp, $author);
            $data['author']['chirps_count'] = (int) $database
                ->query('SELECT COUNT(*) AS aggregate FROM chirps WHERE author_id = ?', [$chirp['author_id']])
                ->fetchAll()[0]['aggregate'];
        } else {
            $chirps = Cycle::orm()->getRepository(Chirp::class);
            /** @var Chirp|null $chirp */
            $chirp = $chirps->select()
                ->load('author', new JoinableLoadOptions(method: LoadMethod::OuterQuery))
                ->where('id', $id)
                ->fetchOne();
            if ($chirp === null) {
                return self::notFound();
            }
            $data = $chirp->toArray();
            $data['author']['chirps_count'] = $chirps->select()->where('author_id', $chirp->author_id)->count();
        }

        return json($data);
    }

    public function like(Request $request, int $id): Response
    {
        // Counted in the database, so two requests at once never lose a like. Cycle::database() is the request's
        // own connection out of the pool: the reads that follow run on it too, and the request's end gives it back.
        $liked = $this->hydration === 'scalar'
            ? Cycle::database()->execute('UPDATE chirps SET likes = likes + 1 WHERE id = ?', [$id])
            : Cycle::database()->update('chirps')->set('likes', new Expression('likes + 1'))->where('id', $id)->run();

        return $liked === 0 ? self::notFound() : $this->show($request, $id);
    }

    private static function notFound(): Response
    {
        return json(['message' => 'Not found'])->withStatus(404);
    }

    private function count(): int
    {
        if ($this->hydration === 'scalar') {
            return (int) Cycle::database()->query('SELECT COUNT(*) AS aggregate FROM chirps')->fetchAll()[0]['aggregate'];
        }

        return Cycle::orm()->getRepository(Chirp::class)->select()->count();
    }

    /** @return list<array<string, mixed>> */
    private function scalarRows(int $offset): array
    {
        $database = Cycle::database();
        $chirps = $database->query(self::CHIRP_SQL . ' ORDER BY id DESC LIMIT ' . self::PER_PAGE . ' OFFSET ' . $offset)->fetchAll();
        if ($chirps === []) {
            return [];
        }
        // The page's authors in one query.
        $ids = array_values(array_unique(array_map(static fn (array $chirp): int => (int) $chirp['author_id'], $chirps)));
        $authors = [];
        foreach ($database->query(self::AUTHOR_SQL . ' WHERE id IN (' . implode(', ', array_fill(0, count($ids), '?')) . ')', $ids)->fetchAll() as $author) {
            $authors[(int) $author['id']] = $author;
        }

        return array_map(static fn (array $chirp): array => self::serializeRow($chirp, $authors[(int) $chirp['author_id']]), $chirps);
    }

    /** @return array<int, Chirp> */
    private function entityRows(int $offset): array
    {
        return [
            ...Cycle::orm()
                ->getRepository(Chirp::class)
                ->select()
                // A query of its own for the page's authors (WHERE id IN (...)), not a join.
                ->load('author', new JoinableLoadOptions(method: LoadMethod::OuterQuery))
                ->orderBy('id', 'DESC')
                ->offset($offset)
                ->limit(self::PER_PAGE)
                ->fetchAll(),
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
        // The schema uses second-precision UTC timestamps. Preserve the entity JSON format.
        return $timestamp === null ? null : str_replace(' ', 'T', $timestamp) . '.000000Z';
    }
}
