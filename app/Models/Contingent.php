<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Contingent extends Model
{
    protected $fillable = [
        'user_id',
        'kpm_id',
        'nama_kontingen',
        'nama_ketua',
        'nomor_telepon',
        'alamat',
    ];

    /**
     * Relasi kontingen dengan akun pengguna.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi kontingen dengan KPM asal.
     */
    public function kpm(): BelongsTo
    {
        return $this->belongsTo(Kpm::class);
    }

    /**
     * Relasi kontingen dengan seluruh riwayat kunjungan booth.
     */
    public function visits(): HasMany
    {
        return $this->hasMany(BoothVisit::class);
    }

    /**
     * Relasi kontingen dengan data registrasi PROCOMA 2026.
     */
    public function registration(): HasOne
    {
        return $this->hasOne(Registration::class);
    }
}