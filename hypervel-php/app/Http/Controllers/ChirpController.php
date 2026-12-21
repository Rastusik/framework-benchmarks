<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Chirp;
use Hypervel\Http\Request;

/**
 * Eloquent models, hydrated and serialized as they are.
 *
 *   GET  /api/v1/chirps             the count, the page, the page's authors                     3 SELECTs
 *   GET  /api/v1/chirps/{id}        the chirp, its author, how many chirps the author has       3 SELECTs
 *   POST /api/v1/chirps/{id}/likes  one more like (an atomic UPDATE), then the chirp as above   1 UPDATE, 3 SELECTs
 */
final class ChirpController
{
    public function health()
    {
        return response()->json(['status' => 'ok'])->withHeader('Vary', 'Accept-Encoding');
    }

    public function index(Request $request)
    {
        $page = max(1, (int) $request->input('page', 1));
        $chirps = Chirp::query()->with('author')->orderByDesc('id')->paginate(50, ['*'], 'page', $page);

        return response()->json($chirps)->withHeader('Vary', 'Accept-Encoding');
    }

    public function show(int $id)
    {
        $chirp = Chirp::query()->find($id);
        if ($chirp === null) {
            return $this->notFound();
        }
        // Reading the author loads it with a query of its own.
        $chirp->author->setAttribute('chirps_count', Chirp::query()->where('author_id', $chirp->author_id)->count());

        return response()->json($chirp)->withHeader('Vary', 'Accept-Encoding');
    }

    public function like(int $id)
    {
        // Counted in the database, so two requests at once never lose a like.
        return Chirp::query()->whereKey($id)->increment('likes') === 0 ? $this->notFound() : $this->show($id);
    }

    private function notFound()
    {
        return response()->json(['message' => 'Not found'], 404)->withHeader('Vary', 'Accept-Encoding');
    }
}
