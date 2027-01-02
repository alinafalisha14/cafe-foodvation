<?php

namespace App\Http\Controllers;

use App\Models\KelolaMeja;
use App\Models\Room;
use App\Models\Menu;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('dashboard', [
            'totalRooms' => Room::count(), 
            'fullRooms' => Room::where('status', 'penuh')->count(),
            'availableTables' => KelolaMeja::where('status', 'tersedia')->count(),
            'occupiedTables' => KelolaMeja::whereIn('status', ['terisi', 'dipesan'])->count(),
            'totalMenus' => Menu::count(),
            'availableMenus' => Menu::where('status', 'tersedia')->count(),
            'endpoints' => [
                //Menus
                ['modul' => 'Menus', 'method' => 'GET', 'uri' => '/menus', 'route' => route('menus.index')],
                ['modul' => 'Menus', 'method' => 'POST', 'uri' => '/menus', 'route' => route('menus.index')],
                ['modul' => 'Menus', 'method' => 'PUT', 'uri' => '/menus/{menu}', 'route' => route('menus.index')],
                ['modul' => 'Menus', 'method' => 'DELETE', 'uri' => '/menus/{menu}', 'route' => route('menus.index')],
                
                //Rooms
                ['modul' => 'Rooms', 'method' => 'GET', 'uri' => '/rooms', 'route' => route('rooms.index')],
                ['modul' => 'Rooms', 'method' => 'POST', 'uri' => '/rooms', 'route' => route('rooms.index')],
                ['modul' => 'Rooms', 'method' => 'PUT', 'uri' => '/rooms/{room}', 'route' => route('rooms.index')],
                ['modul' => 'Rooms', 'method' => 'DELETE', 'uri' => '/rooms/{room}', 'route' => route('rooms.index')],
                
                //Kelola Mejas
                ['modul' => 'Kelola Meja', 'method' => 'GET', 'uri' => '/kelola-mejas', 'route' => route('kelola-mejas.index')],
                ['modul' => 'Kelola Meja', 'method' => 'POST', 'uri' => '/kelola-mejas', 'route' => route('kelola-mejas.index')],
                ['modul' => 'Kelola Meja', 'method' => 'PUT', 'uri' => '/kelola-mejas/{kelolaMeja}', 'route' => route('kelola-mejas.index')],
                ['modul' => 'Kelola Meja', 'method' => 'DELETE', 'uri' => '/kelola-mejas/{kelolaMeja}', 'route' => route('kelola-mejas.index')],
            ],
        ]);
    }
}
