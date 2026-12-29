<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Schedule extends Model
{
    protected $fillable = ['laboratory_id', 'tanggal', 'jam_mulai', 'jam_selesai'];

    protected function casts(): array
    {
        return ['tanggal' => 'date:Y-m-d'];
    }

    public function laboratory(): BelongsTo
    {
        return $this->belongsTo(Laboratory::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    /** Benturan: mulai baru < selesai lama DAN selesai baru > mulai lama (format jam HH:MM). */
    public static function bentrok(string $mulaiBaru, string $selesaiBaru, string $mulaiLama, string $selesaiLama): bool
    {
        return substr($mulaiBaru, 0, 5) < substr($selesaiLama, 0, 5) && substr($selesaiBaru, 0, 5) > substr($mulaiLama, 0, 5);
    }
}
