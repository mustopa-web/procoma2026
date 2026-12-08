<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Registration;
use App\Models\Payment;
use Illuminate\Support\Facades\Storage;

class VerificationController extends Controller
{
    /**
     * Tampilkan daftar seluruh registrasi dan pembayaran untuk Admin.
     */
    public function index()
    {
        $registrations = Registration::with(['contingent.kpm', 'payment', 'user'])
            ->latest()
            ->paginate(15);

        // Ringkasan Statistik Real-Time
        $stats = [
            'total_registrations' => Registration::count(),
            'pending_payments' => Payment::where('payment_status', 'pending_verification')->count(),
            'approved_payments' => Payment::where('payment_status', 'paid')->count(),
            'total_verified_amount' => Payment::where('payment_status', 'paid')->sum('amount'),
        ];

        return view('admin.verifications.index', compact('registrations', 'stats'));
    }

    /**
     * Proses persetujuan atau penolakan pembayaran oleh Admin.
     */
    public function updatePaymentStatus(Request $request, Payment $payment)
    {
        $request->validate([
            'status' => ['required', 'in:paid,rejected'],
            'rejection_reason' => ['required_if:status,rejected', 'nullable', 'string', 'max:500'],
        ], [
            'status.required' => 'Pilih tindakan verifikasi.',
            'rejection_reason.required_if' => 'Alasan penolakan wajib diisi jika pembayaran ditolak.',
        ]);

        $status = $request->status;

        $payment->update([
            'payment_status' => $status,
            'verified_by' => auth()->id(),
            'verified_at' => now(),
            'rejection_reason' => $status === 'rejected' ? $request->rejection_reason : null,
        ]);

        // Perbarui status registrasi berelasi jika disetujui
        if ($status === 'paid') {
            $payment->registration->update([
                'registration_status' => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]);
        }

        $message = $status === 'paid' 
            ? 'Pembayaran berhasil disetujui dan status diubah menjadi LUNAS.' 
            : 'Pembayaran ditolak. Peserta dapat mengunggah bukti baru.';

        return back()->with('success', $message);
    }

    /**
     * Tampilkan bukti pembayaran privat secara aman (Hanya Admin).
     */
    public function showProof(Payment $payment)
    {
        if (!$payment->proof_file_path || !Storage::exists($payment->proof_file_path)) {
            abort(404, 'File bukti pembayaran tidak ditemukan.');
        }

        return Storage::response($payment->proof_file_path);
    }
}