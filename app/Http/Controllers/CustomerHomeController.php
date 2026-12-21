<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CustomerHomeController extends Controller
{
    public function index()
    {
        // Ambil maksimal 2 ruangan dari tabel rooms (jika sudah ada)
        $rooms = (class_exists(Room::class) && Schema::hasTable('rooms'))
            ? Room::take(2)->get()
            : collect();

        // Ambil maksimal 2 meja dari tabel tables (jika Hani sudah bikin), kalau belum ada pakai koleksi kosong
        $tables = Schema::hasTable('tables')
            ? DB::table('tables')->take(2)->get()
            : collect();

        return view('customer.home', compact('rooms', 'tables'));
    }
}