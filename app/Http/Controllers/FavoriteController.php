<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    // GET /favorites - Menampilkan daftar restoran favorit milik user
    public function index()
    {
        $favorites = Favorite::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('favorites.index', compact('favorites'));
    }

    // POST /favorites - Menambahkan restoran ke favorit
    public function store(Request $request)
    {
        $validated = $request->validate([
            'restaurant_name' => 'required|string|max:120',
            'restaurant_desc' => 'nullable|string|max:255',
        ]);

        Favorite::firstOrCreate(
            [
                'user_id' => Auth::id(),
                'restaurant_name' => $validated['restaurant_name'],
            ],
            [
                'restaurant_desc' => $validated['restaurant_desc'] ?? null,
            ]
        );

        return back()->with('success', $validated['restaurant_name'] . ' ditambahkan ke favorit.');
    }

    // DELETE /favorites/{favorite} - Menghapus restoran dari favorit
    public function destroy(Favorite $favorite)
    {
        if ($favorite->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak menghapus favorit ini.');
        }

        $name = $favorite->restaurant_name;
        $favorite->delete();

        return back()->with('success', $name . ' dihapus dari favorit.');
    }
}