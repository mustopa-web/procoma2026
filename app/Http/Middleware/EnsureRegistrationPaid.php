<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Registration;
use Symfony\Component\HttpFoundation\Response;

class EnsureRegistrationPaid
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        // Jika Admin, bebaskan akses tanpa batasan pembayaran
        if ($user && $user->role === 'admin') {
            return $next($request);
        }

        // Ambil data registrasi milik user yang sedang login
        $registration = Registration::where('user_id', $user->id)->first();
        $paymentStatus = optional($registration?->payment)->payment_status;

        // Jika belum memiliki registrasi atau status pembayaran belum 'paid' (lunas),
        // arahkan ke halaman menunggu verifikasi
        if (!$registration || $paymentStatus !== 'paid') {
            return redirect()->route('pending.approval');
        }

        return $next($request);
    }
}