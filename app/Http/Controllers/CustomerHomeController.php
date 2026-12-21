<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CustomerHomeController extends Controller
{
    public function index()
    {
        $rooms = (class_exists(Room::class) && Schema::hasTable('rooms'))
            ? Room::orderBy('id')->take(2)->get()
            : collect();

        $tables = Schema::hasTable('tables')
            ? DB::table('tables')->orderBy('id')->take(2)->get()
            : collect();

        return view('customer.home', compact('rooms', 'tables'));
    }
}