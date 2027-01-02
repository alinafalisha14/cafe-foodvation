<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    private function wantsJson(Request $request): bool
    {
        return $request->expectsJson() || $request->is('api/*');
    }

    // GET /favorites atau GET /api/favorites
    public function index(Request $request)
    {
        $favorites = Favorite::where('user_id', Auth::id())
            ->latest()
            ->get();

        if ($this->wantsJson($request)) {
            return response()->json([
                'message' => 'Daftar favorit berhasil diambil.',
                'data' => $favorites,
            ]);
        }

        return view('favorites.index', compact('favorites'));
    }

    // POST /favorites atau POST /api/favorites
    public function store(Request $request)
    {
        $validated = $request->validate([
            'restaurant_name' => 'required|string|max:120',
            'restaurant_desc' => 'nullable|string|max:255',
        ]);

        $favorite = Favorite::firstOrCreate(
            [
                'user_id' => Auth::id(),
                'restaurant_name' => $validated['restaurant_name'],
            ],
            [
                'restaurant_desc' => $validated['restaurant_desc'] ?? null,
            ]
        );

        $statusCode = $favorite->wasRecentlyCreated ? 201 : 200;
        $message = $validated['restaurant_name'] . ' ditambahkan ke favorit.';

        if ($this->wantsJson($request)) {
            return response()->json([
                'message' => $message,
                'data' => $favorite,
            ], $statusCode);
        }

        return back()->with('success', $message);
    }

    // PUT
    public function update(Request $request, Favorite $favorite)
{
    if ((int) $favorite->user_id !== (int) $request->user()->id) {
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        abort(403);
    }

    $validated = $request->validate([
        'restaurant_name' => ['sometimes', 'string', 'max:255'],
        'restaurant_desc' => ['nullable', 'string', 'max:1000'],
    ]);

    $favorite->update($validated);

    if ($request->expectsJson() || $request->is('api/*')) {
        return response()->json([
            'message' => 'Favorit berhasil diperbarui.',
            'data'    => $favorite->fresh(),
        ]);
    }

    return back()->with('success', 'Favorit berhasil diperbarui.');
}

    // DELETE /favorites/{favorite} atau DELETE /api/favorites/{favorite}
    public function destroy(Request $request, Favorite $favorite)
    {
        if ((int) $favorite->user_id !== (int) Auth::id()) {
            if ($this->wantsJson($request)) {
                return response()->json([
                    'message' => 'Anda tidak berhak menghapus favorit ini.',
                ], 403);
            }

            abort(403, 'Anda tidak berhak menghapus favorit ini.');
        }

        $name = $favorite->restaurant_name;
        $favorite->delete();

        $message = $name . ' dihapus dari favorit.';

        if ($this->wantsJson($request)) {
            return response()->json([
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }
}