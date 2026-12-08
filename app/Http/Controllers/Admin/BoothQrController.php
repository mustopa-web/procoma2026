<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booth;
use App\Models\BoothVisit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

class BoothQrController extends Controller
{
    /**
     * Menampilkan halaman QR Code untuk admin.
     */
    public function showQr(Booth $booth)
    {
        $booth->load('kpm');

        abort_unless($booth->is_active, 404, 'Booth tidak aktif.');

        $scanUrl = route('booths.scan', [
            'token' => $booth->qr_token,
        ]);

        return view('admin.booths.qr', compact('booth', 'scanUrl'));
    }

    /**
     * Menampilkan halaman konfirmasi kunjungan setelah QR dibuka.
     */
    public function showScan(string $token, Request $request)
    {
        $booth = Booth::where('qr_token', $token)
            ->where('is_active', true)
            ->with('kpm')
            ->firstOrFail();

        $user = $request->user();

        abort_unless(
            in_array($user->role, ['ketua_kontingen', 'ketua_delegasi'], true),
            403,
            'Hanya akun ketua kontingen atau ketua delegasi yang dapat mencatat kunjungan.'
        );

        $contingent = $user->contingent;

        if (!$contingent) {
            return response()->view('booths.scan', [
                'booth' => $booth,
                'contingent' => null,
                'alreadyVisited' => false,
                'message' => 'Akun kamu belum terhubung dengan data kontingen. Hubungi admin.',
            ], 403);
        }

        $alreadyVisited = BoothVisit::where('contingent_id', $contingent->id)
            ->where('booth_id', $booth->id)
            ->exists();

        return view('booths.scan', [
            'booth' => $booth,
            'contingent' => $contingent,
            'alreadyVisited' => $alreadyVisited,
            'message' => null,
        ]);
    }

    /**
     * Menyimpan kunjungan satu kali per kontingen dan booth.
     */
    public function storeVisit(string $token, Request $request)
    {
        $user = $request->user();

        abort_unless(
            in_array($user->role, ['ketua_kontingen', 'ketua_delegasi'], true),
            403,
            'Akun ini tidak diizinkan mencatat kunjungan.'
        );

        $booth = Booth::where('qr_token', $token)
            ->where('is_active', true)
            ->firstOrFail();

        $contingent = $user->contingent;

        if (!$contingent) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Akun kamu belum terhubung dengan data kontingen. Hubungi admin.');
        }

        // Pastikan klik berulang tidak mencatat kunjungan ganda.
        $alreadyVisited = BoothVisit::where('contingent_id', $contingent->id)
            ->where('booth_id', $booth->id)
            ->exists();

        if ($alreadyVisited) {
            return redirect()
                ->route('booths.scan', ['token' => $token])
                ->with('error', 'Kunjungan ke booth ini sudah tercatat sebelumnya.');
        }

        try {
            DB::transaction(function () use ($contingent, $booth) {
                BoothVisit::create([
                    'contingent_id' => $contingent->id,
                    'booth_id' => $booth->id,
                    'visited_at' => now(),
                ]);
            });
        } catch (QueryException $exception) {
            // Constraint unik di database menjadi perlindungan terakhir
            // apabila dua permintaan masuk hampir bersamaan.
            $alreadyRecorded = BoothVisit::where('contingent_id', $contingent->id)
                ->where('booth_id', $booth->id)
                ->exists();

            if (!$alreadyRecorded) {
                throw $exception;
            }

            return redirect()
                ->route('booths.scan', ['token' => $token])
                ->with('error', 'Kunjungan ke booth ini sudah tercatat sebelumnya.');
        }

        return redirect()
            ->route('booths.scan', ['token' => $token])
            ->with('success', 'Kunjungan booth berhasil dicatat!');
    }
}