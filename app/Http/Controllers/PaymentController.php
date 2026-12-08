<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registration;
use App\Models\Payment;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    /**
     * Tampilkan halaman pembayaran untuk peserta yang login.
     */
    public function show()
    {
        $user = auth()->user();
        $registration = Registration::with(['contingent', 'payment'])
            ->where('user_id', $user->id)
            ->first();

        if (!$registration) {
            return redirect()->route('registration.create')
                ->with('error', 'Silakan isi formulir registrasi terlebih dahulu.');
        }

        $payment = $registration->payment;

        return view('auth.payment-page', compact('registration', 'payment'));
    }

    /**
     * Proses pembaruan metode pembayaran dan unggah bukti transfer.
     */
    public function update(Request $request)
    {
        $user = auth()->user();
        $registration = Registration::where('user_id', $user->id)->first();

        if (!$registration) {
            return redirect()->route('registration.create');
        }

        $payment = $registration->payment;

        // Validasi input metode pembayaran dan file bukti transfer
        $request->validate([
            'payment_method' => ['required', 'string', 'in:DANA,BRI'],
            'proof_file' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'], // Maks 2MB
        ], [
            'payment_method.required' => 'Pilih metode pembayaran.',
            'payment_method.in' => 'Metode pembayaran tidak valid.',
            'proof_file.required' => 'Bukti transfer wajib diunggah.',
            'proof_file.mimes' => 'Format file harus JPG, JPEG, PNG, atau PDF.',
            'proof_file.max' => 'Ukuran file maksimal adalah 2MB.',
        ]);

        // Simpan file ke storage privat secara aman (folder 'payment-proofs')
        $path = $request->file('proof_file')->store('payment-proofs', 'local');

        // Perbarui data pembayaran
        $payment->update([
            'payment_method' => $request->payment_method,
            'payment_status' => 'pending_verification', // Menunggu verifikasi admin
            'proof_file_path' => $path,
            'uploaded_at' => now(),
            'rejection_reason' => null, // Reset alasan penolakan jika sebelumnya ditolak
        ]);

        return redirect()->route('payment.show')
            ->with('success', 'Bukti pembayaran berhasil diunggah! Menunggu verifikasi dari panitia.');
    }
}