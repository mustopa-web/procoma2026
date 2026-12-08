<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registration;
use App\Models\Payment;
use App\Models\Contingent;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RegistrationController extends Controller
{
    /**
     * Tampilkan formulir registrasi PROCOMA 2026.
     */
    public function create()
    {
        $user = auth()->user();

        // Periksa apakah ketua sudah punya data kontingen
        $contingent = $user->contingent;
        if (!$contingent) {
            return redirect()->route('dashboard')
                ->with('error', 'Silakan lengkapi data kontingen terlebih dahulu.');
        }

        // Jika sudah memiliki registrasi, arahkan ke halaman pembayaran atau status
        $registration = Registration::where('user_id', $user->id)->first();
        if ($registration) {
            return redirect()->route('payment.show');
        }

        return view('auth.registration-form', compact('contingent'));
    }

    /**
     * Proses penyimpanan formulir registrasi (Validasi Server 10-20 Delegasi).
     */
    public function store(Request $request)
    {
        $user = auth()->user();
        $contingent = $user->contingent;

        if (!$contingent) {
            return redirect()->route('dashboard')->with('error', 'Data kontingen tidak ditemukan.');
        }

        // Cegah registrasi ganda
        $existing = Registration::where('user_id', $user->id)->first();
        if ($existing) {
            return redirect()->route('payment.show');
        }

        // Validasi ketat di sisi server (Aturan Bisnis: min 10, maks 20)
        $request->validate([
            'delegation_count' => ['required', 'integer', 'min:10', 'max:20'],
        ], [
            'delegation_count.required' => 'Jumlah delegasi wajib diisi.',
            'delegation_count.integer' => 'Jumlah delegasi harus berupa angka bulat.',
            'delegation_count.min' => 'Jumlah delegasi minimal adalah 10 orang.',
            'delegation_count.max' => 'Jumlah delegasi maksimal adalah 20 orang.',
        ]);

        $count = (int) $request->delegation_count;
        $unitPrice = 100000.00;
        $totalAmount = $count * $unitPrice;

        // Gunakan Database Transaction untuk keamanan konsistensi data
        DB::beginTransaction();
        try {
            // Buat nomor registrasi unik, misal: PROC-2026-XXXX
            $regNumber = 'PROC-2026-' . strtoupper(Str::random(6));

            $registration = Registration::create([
                'registration_number' => $regNumber,
                'user_id' => $user->id,
                'contingent_id' => $contingent->id,
                'delegation_count' => $count,
                'unit_price' => $unitPrice,
                'total_amount' => $totalAmount,
                'registration_status' => 'submitted',
                'submitted_at' => now(),
            ]);

            // Buat record pembayaran default (unpaid) yang berelasi dengan registrasi ini
            Payment::create([
                'registration_id' => $registration->id,
                'payment_method' => 'DANA', // Default awal
                'amount' => $totalAmount,
                'payment_status' => 'unpaid',
            ]);

            DB::commit();

            return redirect()->route('payment.show')
                ->with('success', 'Registrasi berhasil disimpan! Silakan lanjutkan ke tahap pembayaran.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }
}