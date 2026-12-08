<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booth extends Model
{
    protected $fillable = [
        'kpm_id',
        'nama_booth',
        'lokasi',
        'qr_token',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Relasi booth dengan KPM pemilik.
     */
    public function kpm(): BelongsTo
    {
        return $this->belongsTo(Kpm::class);
    }

    /**
     * Relasi booth dengan seluruh data kunjungan.
     */
    public function visits(): HasMany
    {
        return $this->hasMany(BoothVisit::class);
    }
}