<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class BookingController extends Controller
{
    // GET /bookings - Menampilkan daftar booking customer & form input
    public function index(Request $request)
    {
        $bookings = Booking::with('room')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        $rooms = class_exists(Room::class) && Schema::hasTable('rooms')
            ? Room::all()
            : collect();

        $selectedRoomId = $request->query('room_id');
        $selectedTableLabel = $request->query('table_label');
        $selectedChoiceName = $request->query('choice_name');

        return view('bookings.index', compact(
            'bookings',
            'rooms',
            'selectedRoomId',
            'selectedTableLabel',
            'selectedChoiceName'
        ));
    }

    // POST /bookings - Menyimpan booking baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'nullable|exists:rooms,id',
            'nama_pemesan' => 'required|string|max:120',
            'tanggal_booking' => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
            'jumlah_orang' => 'required|integer|min:1',
            'catatan' => 'nullable|string|max:500',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['status'] = 'pending';

        Booking::create($validated);

        return redirect()->route('bookings.index')
            ->with('success', 'Booking berhasil dibuat.');
    }

    // DELETE /bookings/{booking} - Menghapus / membatalkan booking milik customer
    public function destroy(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak menghapus booking ini.');
        }

        $booking->delete();

        return redirect()->route('bookings.index')
            ->with('success', 'Booking berhasil dihapus.');
    }
}