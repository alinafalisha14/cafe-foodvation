<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    // 1. READ (nampilin semua data)
    public function index(Request $request)
    {
        $menus = Menu::all();

        if ($request->wantsJson()) {
            return response()->json(['data' => $menus]);
        }

        return view('menus.index', compact('menus'));
    }

    //2. CREATE
    public function create()
    {
        return view('menus.create');
    }

    // 3. STORE (nyimpen data baru ke database)
    public function store(Request $request)
    {
        $request->merge([
            'status' => strtolower(trim((string) $request->input('status'))),
        ]);

        $validated = $request->validate([
            'nama_menu' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'harga' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:tersedia,habis',
        ]);

        $menu = Menu::create($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Menu berhasil ditambahkan!',
                'data' => $menu,
            ], 201);
        }

        return redirect()->route('menus.index')->with('success', 'Menu berhasil ditambahkan!');
    }

    // 4. NAMPILIN form edit data
    public function edit(Menu $menu)
    {
        return view('menus.edit', compact('menu'));
    }

    // 5. UPDATE data di database
    public function update(Request $request, Menu $menu)
    {
        $request->merge([
            'status' => strtolower(trim((string) $request->input('status'))),
        ]);
        
        $validated = $request->validate([
            'nama_menu' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'harga' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:tersedia,habis',
        ]);

        $menu->update($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Menu berhasil diperbarui!',
                'data' => $menu->fresh(),
            ]);
        }

        return redirect()->route('menus.index')->with('success', 'Menu berhasil diperbarui!');
    }

    // 6. DELETE data dari database
    public function destroy(Request $request, Menu $menu)
    {
        $menu->delete();

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Menu berhasil dihapus!']);
        }

        return redirect()->route('menus.index')->with('success', 'Menu berhasil dihapus!');
    }
}