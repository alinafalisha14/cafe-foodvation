<?php

namespace App\Services;

use App\Models\Room;

class RoomStatusService
{
    public function sync(?int $roomId): void
    {
        if (! $roomId){
            return;
        }

        $room = Room::with('tables')->find($roomId);
        if (! $room) {
            return;
        }

        $tables = $room->tables;
        if ($tables->isEmpty()){
            $room->update(['status' => 'tersedia']);
            return;
        }

        $allOccupiedOrReserved = $tables->every(
            fn ($table) => in_array($table->status, ['terisi', 'dipesan'], true)
        );

        $room->update([
            'status' => $allOccupiedOrReserved ? 'penuh' : 'tersedia',
        ]);
    }
}