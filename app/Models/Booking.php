<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'user_id',
    'room_id',
    'nama_pemesan',
    'tanggal_booking',
    'jam_mulai',
    'jam_selesai',
    'jumlah_orang',
    'status',
    'catatan',
])]
class Booking extends Model
{
    use HasFactory;

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function review()
    {
        return $this->hasOne(\App\Models\Review::class);
    }
}