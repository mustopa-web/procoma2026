<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'registration_id',
        'payment_method',
        'amount',
        'payment_status',
        'proof_file_path',
        'uploaded_at',
        'verified_by',
        'verified_at',
        'rejection_reason',
    ];

    /**
     * Relasi pembayaran dengan registrasi.
     */
    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }

    /**
     * Relasi dengan Admin yang memverifikasi pembayaran.
     */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}