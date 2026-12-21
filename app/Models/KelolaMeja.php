<?php

namespace App\Models;

use App\Services\RoomStatusService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KelolaMeja extends Model
{
    use HasFactory;
    protected $fillable = [
        'nomor_meja',
        'kapasitas',
        'status',
        'room_id',
    ];

    public function room(): BelongsTo{
        return $this->belongsTo(Room::class, 'room_id');
    }

    protected static function booted(): void
    {
        static::saved(function (KelolaMeja $table): void{
            $service = app(RoomStatusService::class);
            $service->sync($table->room_id);

            if ($table->wasChanged('room_id')){
                $service->sync($table->getOriginal('room_id'));
            }
        });

        static::deleted(function (KelolaMeja $table): void{
            app(RoomStatusService::class)->sync($table->room_id);
        });
    }
}
