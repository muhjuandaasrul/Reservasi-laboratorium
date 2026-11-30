<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Laboratory extends Model
{
    protected $fillable = ['kode', 'nama', 'lokasi', 'kapasitas', 'deskripsi'];

    public function equipment(): HasMany
    {
        return $this->hasMany(Equipment::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }
}
