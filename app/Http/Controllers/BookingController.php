<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $hasRoomRelation = method_exists(Booking::class, 'room');
        $bookingsQuery = Booking::where('user_id', Auth::id())->latest();
        if ($hasRoomRelation) {
            $bookingsQuery->with('room');
        }
        $bookings = $bookingsQuery->get();

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'message' => 'Data booking berhasil diambil.',
                'data' => $bookings,
            ]);
        }

        $rooms = (class_exists(Room::class) && Schema::hasTable('rooms'))
            ? Room::orderBy('id')->get()
            : collect();

        $menus = Schema::hasTable('menus')
            ? DB::table('menus')->orderBy('id')->get()
            : collect();

        $selectedRoomId = $request->query('room_id');
        $selectedTableId = $request->query('table_id');
        $selectedTableLabel = $request->query('table_label');
        $selectedChoiceName = $request->query('choice_name');

        // Tentukan tipe pilihan: 'room', 'table', atau null (jika buka Riwayat Booking langsung)
        $selectionType = null;
        if (!empty($selectedRoomId) || (is_string($selectedChoiceName) && stripos($selectedChoiceName, 'room') !== false || stripos($selectedChoiceName ?? '', 'lounge') !== false || stripos($selectedChoiceName ?? '', 'ruangan') !== false)) {
            $selectionType = 'room';
        } elseif (!empty($selectedTableId) || !empty($selectedTableLabel) || (is_string($selectedChoiceName) && stripos($selectedChoiceName, 'meja') !== false)) {
            $selectionType = 'table';
        }

        // Cocokkan room_id otomatis kalau datang dari card ruangan DB
        $selectedRoom = null;
        if (!empty($selectedRoomId)) {
            $selectedRoom = $rooms->firstWhere('id', (int) $selectedRoomId);
        } elseif ($selectionType === 'room' && !empty($selectedChoiceName)) {
            $selectedRoom = $rooms->first(function ($room) use ($selectedChoiceName) {
                $name = $room->name ?? $room->nama_ruangan ?? '';
                return strcasecmp(trim($name), trim($selectedChoiceName)) === 0;
            });
            $selectedRoomId = $selectedRoom?->id;
        }

        $hasMenuColumn = Schema::hasTable('bookings') && Schema::hasColumn('bookings', 'menu_id');

        return view('bookings.index', compact(
            'bookings',
            'rooms',
            'menus',
            'selectedRoom',
            'selectedRoomId',
            'selectedTableId',
            'selectedTableLabel',
            'selectedChoiceName',
            'selectionType',
            'hasMenuColumn'
        ));
    }

    public function store(Request $request)
    {
        $hasMenusTable = Schema::hasTable('menus');
        $hasMenuColumn = Schema::hasTable('bookings') && Schema::hasColumn('bookings', 'menu_id');

        $rules = [
            'room_id' => 'nullable|exists:rooms,id',
            'choice_type' => 'nullable|in:room,table',
            'choice_name' => 'nullable|string|max:120',
            'table_label' => 'nullable|string|max:120',
            'nama_pemesan' => 'required|string|max:120',
            'tanggal_booking' => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after_or_equal:jam_mulai',
            'jumlah_orang' => 'required|integer|min:1',
            'catatan' => 'nullable|string|max:500',
        ];

        if ($hasMenusTable) {
            $rules['menu_id'] = 'nullable|exists:menus,id';
        }

        $validated = $request->validate($rules);

        $choiceLabel = trim((string) ($validated['choice_name'] ?? $validated['table_label'] ?? ''));
        $catatan = trim((string) ($validated['catatan'] ?? ''));

        // Simpan info meja/pilihan ke catatan jika kolom khusus belum ada di tabel bookings
        if (($validated['choice_type'] ?? null) === 'table' && $choiceLabel !== '') {
            $prefix = '[Meja: ' . $choiceLabel . ']';
            if (!str_contains($catatan, $prefix)) {
                $catatan = $catatan !== '' ? $prefix . ' ' . $catatan : $prefix;
            }
        } elseif ($choiceLabel !== '' && empty($validated['room_id']) && !str_contains($catatan, $choiceLabel)) {
            $prefix = '[Pilihan: ' . $choiceLabel . ']';
            $catatan = $catatan !== '' ? $prefix . ' ' . $catatan : $prefix;
        }

        $payload = [
            'user_id' => Auth::id(),
            'room_id' => $validated['room_id'] ?? null,
            'nama_pemesan' => $validated['nama_pemesan'],
            'tanggal_booking' => $validated['tanggal_booking'],
            'jam_mulai' => $validated['jam_mulai'],
            'jam_selesai' => $validated['jam_selesai'],
            'jumlah_orang' => $validated['jumlah_orang'],
            'catatan' => $catatan !== '' ? $catatan : null,
            'status' => 'pending',
        ];

        if ($hasMenuColumn && !empty($validated['menu_id'])) {
            $payload['menu_id'] = $validated['menu_id'];
        } elseif (!empty($validated['menu_id']) && $hasMenusTable) {
            // Fallback pre-order menu di catatan jika migrasi bookings belum punya kolom menu_id
            $menu = DB::table('menus')->where('id', $validated['menu_id'])->first();
            if ($menu) {
                $menuName = $menu->name ?? $menu->nama_menu ?? ('Menu #' . $menu->id);
                $menuTag = '[Pre-order: ' . $menuName . ']';
                $payload['catatan'] = $payload['catatan']
                    ? $payload['catatan'] . ' ' . $menuTag
                    : $menuTag;
            }
        }

        $booking = Booking::create($payload);

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'message' => 'Booking berhasil dibuat.',
                'data' => $booking,
            ], 201);
        }

        return redirect()->route('bookings.index')
            ->with('success', 'Booking berhasil dibuat.');
    }

    public function update(Request $request, Booking $booking)
{
    if ((int) $booking->user_id !== (int) $request->user()->id) {
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        abort(403);
    }

    $validated = $request->validate([
        'room_id'         => ['nullable', 'integer', 'exists:rooms,id'],
        'nama_pemesan'    => ['sometimes', 'string', 'max:255'],
        'tanggal_booking' => ['sometimes', 'date'],
        'jam_mulai'       => ['sometimes', 'date_format:H:i,H:i:s'],
        'jam_selesai'     => ['sometimes', 'date_format:H:i,H:i:s', 'after:jam_mulai'],
        'jumlah_orang'    => ['sometimes', 'integer', 'min:1'],
        'catatan'         => ['nullable', 'string', 'max:500'],
    ]);

    $booking->update($validated);

    if ($request->expectsJson() || $request->is('api/*')) {
        return response()->json([
            'message' => 'Booking berhasil diperbarui.',
            'data'    => $booking->fresh(),
        ]);
    }

    return back()->with('success', 'Booking berhasil diperbarui.');
}

public function destroy(Request $request, Booking $booking)
{
    if ((int) $booking->user_id !== (int) Auth::id()) {
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'message' => 'Anda tidak berhak menghapus booking ini.',
            ], 403);
        }

        abort(403, 'Anda tidak berhak menghapus booking ini.');
    }

    $booking->delete();

    if ($request->expectsJson() || $request->is('api/*')) {
        return response()->json([
            'message' => 'Booking berhasil dihapus.',
        ]);
    }

    return redirect()->route('bookings.index')
        ->with('success', 'Booking berhasil dihapus.');
}
}