<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Registration extends Model
{
    protected $fillable = [
        'registration_number',
        'user_id',
        'contingent_id',
        'delegation_count',
        'unit_price',
        'total_amount',
        'registration_status',
        'submitted_at',
        'approved_by',
        'approved_at',
        'rejection_reason',
    ];

    /**
     * Relasi registrasi dengan akun pengguna (Ketua).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi registrasi dengan data kontingen.
     */
    public function contingent(): BelongsTo
    {
        return $this->belongsTo(Contingent::class);
    }

    /**
     * Relasi registrasi dengan data pembayaran.
     */
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    /**
     * Relasi dengan Admin yang menyetujui.
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}