<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Room;
use Illuminate\Support\Facades\Auth;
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

        $restaurants = [
            [
                'name' => 'Cafe Foodvation',
                'desc' => 'Kopi & ruang santai untuk kerja atau kumpul.',
            ],
            [
                'name' => 'Foodvation Bistro',
                'desc' => 'Restoran keluarga dengan area privat & menu hangat.',
            ],
        ];

        $favoritesByName = (class_exists(Favorite::class) && Schema::hasTable('favorites'))
            ? Favorite::where('user_id', Auth::id())->get()->keyBy('restaurant_name')
            : collect();

        return view('customer.home', compact('rooms', 'tables', 'restaurants', 'favoritesByName'));
    }
}