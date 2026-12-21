<?php

namespace App\Http\Controllers;

use App\Models\Chirp;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;

/**
 * Eloquent models, hydrated and serialized as they are.
 *
 *   GET  /api/v1/chirps             the count, the page, the page's authors                     3 SELECTs
 *   GET  /api/v1/chirps/{id}        the chirp, its author, how many chirps the author has       3 SELECTs
 *   POST /api/v1/chirps/{id}/likes  one more like (an atomic UPDATE), then the chirp as above   1 UPDATE, 3 SELECTs
 */
class ChirpController extends Controller
{
    public function index(): LengthAwarePaginator
    {
        return Chirp::with('author')->orderByDesc('id')->paginate(50);
    }

    public function show(int $chirp): Chirp|JsonResponse
    {
        $model = Chirp::find($chirp);
        if ($model === null) {
            return response()->json(['message' => 'Not found'], 404);
        }
        // Reading the author loads it with a query of its own.
        $model->author->setAttribute('chirps_count', Chirp::where('author_id', $model->author_id)->count());

        return $model;
    }

    public function like(int $chirp): Chirp|JsonResponse
    {
        // Counted in the database, so two requests at once never lose a like.
        return Chirp::whereKey($chirp)->increment('likes') === 0
            ? response()->json(['message' => 'Not found'], 404)
            : $this->show($chirp);
    }
}
