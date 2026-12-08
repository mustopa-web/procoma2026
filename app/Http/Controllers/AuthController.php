<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Contingent;
use App\Models\Registration;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        }

        return back()
            ->withErrors([
                'email' => 'Email atau kata sandi tidak sesuai.',
            ])
            ->onlyInput('email');
    }

    public function showRegister()
    {
        $kpms = \App\Models\Kpm::all();
        return view('auth.register', compact('kpms'));
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'nama_kontingen' => ['required', 'string', 'max:255'],
            'kpm_id' => ['nullable', 'exists:kpms,id'],
            'nomor_telepon' => ['required', 'string', 'max:20'],
            'delegation_count' => ['required', 'integer', 'min:10', 'max:20'],
            'payment_method' => ['required', 'in:DANA,BRI'],
            'proof_file' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        DB::beginTransaction();
        try {
            // 1. Buat User
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'ketua_kontingen',
            ]);

            // 2. Buat Kontingen
            $contingent = Contingent::create([
                'user_id' => $user->id,
                'kpm_id' => $request->kpm_id,
                'nama_kontingen' => $request->nama_kontingen,
                'nama_ketua' => $request->name,
                'nomor_telepon' => $request->nomor_telepon,
            ]);

            // 3. Buat Registrasi
            $count = (int) $request->delegation_count;
            $unitPrice = 100000.00;
            $totalAmount = $count * $unitPrice;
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

            // 4. Simpan Bukti Pembayaran ke Storage Privat
            $path = $request->file('proof_file')->store('payment-proofs', 'local');

            // 5. Buat Payment (Status Pending Verification)
            Payment::create([
                'registration_id' => $registration->id,
                'payment_method' => $request->payment_method,
                'amount' => $totalAmount,
                'payment_status' => 'pending_verification',
                'proof_file_path' => $path,
                'uploaded_at' => now(),
            ]);

            DB::commit();

            Auth::login($user);
            $request->session()->regenerate();

            return redirect()->route('pending.approval');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    public function pendingApproval()
    {
        $user = auth()->user();
        $registration = Registration::with('payment')->where('user_id', $user->id)->first();

        if ($registration && optional($registration->payment)->payment_status === 'paid') {
            return redirect()->route('dashboard');
        }

        return view('auth.pending-approval', compact('registration'));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}