<?php

declare(strict_types=1);

namespace App\Api;

use App\Model\Chirp;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Yiisoft\DataResponse\ResponseFactory\DataResponseFactoryInterface;
use Yiisoft\Router\CurrentRoute;

/**
 * Every endpoint runs several statements, as an application's does:
 *
 *   GET  /api/v1/chirps             the count, the page, the page's authors (with('author'))    3 SELECTs
 *   GET  /api/v1/chirps/{id}        the chirp, its author, how many chirps the author has       3 SELECTs
 *   POST /api/v1/chirps/{id}/likes  one more like (an atomic UPDATE), then the chirp as above   1 UPDATE, 3 SELECTs
 *
 * All of it through ActiveRecord: the records are hydrated and the response is made from them.
 */
final class ChirpAction
{
    public function health(DataResponseFactoryInterface $factory): ResponseInterface
    {
        return $factory->createResponse(['status' => 'ok']);
    }

    public function index(ServerRequestInterface $request, DataResponseFactoryInterface $factory): ResponseInterface
    {
        $page = max(1, (int) ($request->getQueryParams()['page'] ?? 1));
        $total = (int) Chirp::query()->count();
        $last = max(1, (int) ceil($total / 50));
        $rows = Chirp::query()->with('author')->orderBy(['id' => SORT_DESC])->offset(($page - 1) * 50)->limit(50)->all();
        $path = '/api/v1/chirps';
        $url = static fn (int $number): string => $path . '?page=' . $number;
        $links = [['url' => $page > 1 ? $url($page - 1) : null, 'label' => '&laquo; Previous', 'active' => false]];
        for ($i = 1; $i <= $last; $i++) {
            $links[] = ['url' => $url($i), 'label' => (string) $i, 'active' => $i === $page];
        }
        $links[] = ['url' => $page < $last ? $url($page + 1) : null, 'label' => 'Next &raquo;', 'active' => false];
        return $factory->createResponse([
            'current_page' => $page,
            'data' => array_map(self::serializeChirp(...), $rows),
            'first_page_url' => $url(1),
            'from' => $rows ? ($page - 1) * 50 + 1 : null,
            'last_page' => $last,
            'last_page_url' => $url($last),
            'links' => $links,
            'next_page_url' => $page < $last ? $url($page + 1) : null,
            'path' => $path,
            'per_page' => 50,
            'prev_page_url' => $page > 1 ? $url($page - 1) : null,
            'to' => $rows ? ($page - 1) * 50 + count($rows) : null,
            'total' => $total,
        ]);
    }

    public function show(CurrentRoute $route, DataResponseFactoryInterface $factory): ResponseInterface
    {
        return self::detail((int) $route->getArgument('id'), $factory);
    }

    public function like(CurrentRoute $route, DataResponseFactoryInterface $factory): ResponseInterface
    {
        $id = (int) $route->getArgument('id');
        // Counted in the database, so two requests at once never lose a like.
        $liked = (new Chirp())->updateAllCounters(['likes' => 1], ['id' => $id]);
        return $liked === 0 ? self::notFound($factory) : self::detail($id, $factory);
    }

    private static function detail(int $id, DataResponseFactoryInterface $factory): ResponseInterface
    {
        $chirp = Chirp::query()->where(['id' => $id])->one();
        if ($chirp === null) {
            return self::notFound($factory);
        }
        // Reading the author loads the record the chirp refers to.
        $data = self::serializeChirp($chirp);
        $data['author']['chirps_count'] = (int) Chirp::query()->where(['author_id' => $chirp->author_id])->count();
        return $factory->createResponse($data);
    }

    private static function notFound(DataResponseFactoryInterface $factory): ResponseInterface
    {
        return $factory->createResponse(['message' => 'Not found'])->withStatus(404);
    }

    private static function serializeChirp(Chirp $chirp): array
    {
        $author = $chirp->author();
        return [
            'id' => (int) $chirp->id,
            'text' => $chirp->text,
            'likes' => (int) $chirp->likes,
            'author_id' => (int) $chirp->author_id,
            'created_at' => self::timestamp($chirp->created_at),
            'updated_at' => self::timestamp($chirp->updated_at),
            'author' => [
                'id' => (int) $author->id,
                'username' => $author->username,
                'created_at' => self::timestamp($author->created_at),
                'updated_at' => self::timestamp($author->updated_at),
            ],
        ];
    }

    private static function timestamp(\DateTimeInterface|string|null $value): ?string
    {
        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d\TH:i:s.u\Z');
        }

        return $value === null ? null : str_replace(' ', 'T', $value) . '.000000Z';
    }
}
