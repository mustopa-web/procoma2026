<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kpm extends Model
{
    protected $fillable = [
        'nama_kpm',
        'nama_universitas',
        'kode_kpm',
        'deskripsi',
        'logo',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function booths(): HasMany
    {
        return $this->hasMany(Booth::class);
    }

    public function contingents(): HasMany
    {
        return $this->hasMany(Contingent::class);
    }
}