<?php

namespace App\Http\Controllers;

 use App\Models\Room;
 use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index(Request $request){
        $rooms = Room::withCount([
            'tables',
            'tables as occupied_tables_count' => fn ($q) => $q->whereIn('status', ['terisi', 'dipesan']),
        ])->latest()->get();

        if ($request->wantsJson()) {
            return response()->json(['data' => $rooms]);
        }

        return view('rooms.index',compact('rooms'));
    }

    public function create(){
        return view('rooms.create');
    }

    public function store(Request $request){
        $validated = $request->validate([
            'nama_ruangan'=>'required|string|max:255',
            'kapasitas'=> 'required|integer|min:1',
            'deskripsi'=>'nullable|string',
            'status'=>'required|in:tersedia,penuh',
        ]);

        $room = Room::create($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Data ruangan berhasil ditambahkan',
                'data' => $room,
            ], 201);
        }

        return redirect()->route('rooms.index')->with('success','Data ruangan berhasil ditambahkan');
    }

    public function show(Request $request, Room $room){
        if ($request->wantsJson()) {
            return response()->json(['data' => $room]);
        }

        return view('rooms.show', compact('room'));
    }

    public function  edit(Room $room){
        return view('rooms.edit', compact('room'));
    }

    public function update(Request $request, Room $room){
        $validated = $request->validate([
            'nama_ruangan'=>'required|string|max:255',
            'kapasitas'=>'required|integer|min:1',
            'deskripsi'=>'nullable|string',
            'status'=>'required|in:tersedia,penuh',
        ]);

        $room->update($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Data ruangan berhasil diperbarui',
                'data' => $room->fresh(),
            ]);
        }

        return redirect()->route('rooms.index')->with('success','Data ruangan berhasil diperbarui');
    }

    public function destroy(Request $request, Room $room){
        $room->delete();

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Data ruangan berhasil dihapus.']);
        }

        return redirect()->route('rooms.index')->with('success','Data ruangan berhasil dihapus.');
    }
}