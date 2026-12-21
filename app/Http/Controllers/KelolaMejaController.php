<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\KelolaMeja;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KelolaMejaController extends Controller
{
    //Get
    public function index(Request $request){
        
        $query = KelolaMeja::with('room')->latest();
        
        if($request->filled('status')){
            $query->where('status', $request->string('status'));
        }

        if($request->filled('room_id')) {
            $query->where('room_id', $request->integer('room_id'));
        }

        $tables = $query->get();
        $rooms = Room::orderBy('nama_ruangan')->get();

        if ($request->wantsJson()) {
            return response()->json(['data' => $tables]);
        }

        return view('kelola-meja.index', compact('tables', 'rooms'));
    }

    public function create(){
        $rooms = Room::all();

        return view('kelola-meja.create', compact('rooms'));
    }

    public function store(Request $request){
        $validated = $request->validate([
            'nomor_meja' => ['required', 'string', 'max:255', Rule::unique('kelola_mejas', 'nomor_meja')],
            'kapasitas' => 'required|integer|min:1',
            'status' => 'required|in:tersedia,terisi,dipesan',
            'room_id' => 'nullable|exists:rooms,id',
        ]);

        $table = KelolaMeja::create($validated);

        if($request->wantsJson()){
            return response()->json([
                'message' => 'Data meja berhasil ditambahkan.',
                'data' => $table,
            ], 201);
        }

        return redirect()->route('kelola-mejas.index')->with('success', 'Data meja berhasil ditambahkan.');
    }

    public function edit(KelolaMeja $kelolaMeja){
        $rooms = Room::all();

        return view('kelola-meja.edit', compact('kelolaMeja', 'rooms'));
    }

    public function update(Request $request, KelolaMeja $kelolaMeja){
        $validated = $request->validate([
            'nomor_meja' => ['required','string','max:255',Rule::unique('kelola_mejas', 'nomor_meja')->ignore($kelolaMeja->id),],
            'kapasitas' => 'required|integer|min:1',
            'status' => 'required|in:tersedia,terisi,dipesan',
            'room_id' => 'nullable|exists:rooms,id',
        ]);

        $kelolaMeja->update($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Data meja berhasil diperbarui.',
                'data' => $kelolaMeja->fresh(),
            ]);
        }

        return redirect()->route('kelola-mejas.index')->with('success', 'Data meja berhasil diperbarui.');
    }

    public function destroy(Request $request, KelolaMeja $kelolaMeja){
        $kelolaMeja->delete();

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Data meja berhasil dihapus.']);
        }

        return redirect()->route('kelola-mejas.index')->with('success', 'Data meja berhasil dihapus.');
    }
}
