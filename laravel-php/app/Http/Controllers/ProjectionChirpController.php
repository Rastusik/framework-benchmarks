<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

/**
 * The query builder alone: rows as they come, no Eloquent models.
 *
 *   GET  /api/v1/chirps             the count, the page, the page's authors                     3 SELECTs
 *   GET  /api/v1/chirps/{id}        the chirp, its author, how many chirps the author has       3 SELECTs
 *   POST /api/v1/chirps/{id}/likes  one more like (an atomic UPDATE), then the chirp as above   1 UPDATE, 3 SELECTs
 */
class ProjectionChirpController extends Controller
{
    public function index(): LengthAwarePaginator
    {
        $page = DB::table('chirps')->orderByDesc('id')->paginate(50);
        $ids = [];
        foreach ($page->items() as $row) {
            $ids[$row->author_id] = true;
        }
        $authors = $ids === [] ? [] : DB::table('authors')->whereIn('id', array_keys($ids))->get()->keyBy('id')->all();

        return $page->through(fn (object $row): array => $this->serialize($row, $authors[$row->author_id]));
    }

    public function show(int $chirp): JsonResponse
    {
        $row = DB::table('chirps')->where('id', $chirp)->first();
        if ($row === null) {
            return response()->json(['message' => 'Not found'], 404);
        }
        $author = DB::table('authors')->where('id', $row->author_id)->first();
        $data = $this->serialize($row, $author);
        $data['author']['chirps_count'] = DB::table('chirps')->where('author_id', $row->author_id)->count();

        return response()->json($data);
    }

    public function like(int $chirp): JsonResponse
    {
        // Counted in the database, so two requests at once never lose a like.
        return DB::table('chirps')->where('id', $chirp)->increment('likes') === 0
            ? response()->json(['message' => 'Not found'], 404)
            : $this->show($chirp);
    }

    private function serialize(object $row, object $author): array
    {
        return [
            'id' => (int) $row->id,
            'text' => $row->text,
            'likes' => (int) $row->likes,
            'author_id' => (int) $row->author_id,
            'created_at' => $this->timestamp($row->created_at),
            'updated_at' => $this->timestamp($row->updated_at),
            'author' => [
                'id' => (int) $author->id,
                'username' => $author->username,
                'created_at' => $this->timestamp($author->created_at),
                'updated_at' => $this->timestamp($author->updated_at),
            ],
        ];
    }

    private function timestamp(?string $value): ?string
    {
        return $value === null ? null : str_replace(' ', 'T', $value).'.000000Z';
    }
}
