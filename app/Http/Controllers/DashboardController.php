<?php

namespace App\Http\Controllers;

use App\Models\Booth;
use App\Models\BoothVisit;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Dashboard utama berdasarkan role pengguna.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'admin') {
            return view('admin.dashboard');
        }

        $this->authorizeContingentUser($user->role);

        $contingent = $user->contingent;

        $activeBooths = Booth::with('kpm')
            ->where('is_active', true)
            ->orderBy('nama_booth')
            ->get();

        $visits = collect();
        $visitedBoothIds = collect();

        if ($contingent) {
            $visits = BoothVisit::with('booth.kpm')
                ->where('contingent_id', $contingent->id)
                ->whereHas('booth', function ($query) {
                    $query->where('is_active', true);
                })
                ->orderByDesc('visited_at')
                ->get();

            $visitedBoothIds = $visits
                ->pluck('booth_id')
                ->unique()
                ->values();
        }

        $totalBooths = $activeBooths->count();
        $visitedCount = $visitedBoothIds->count();

        $notVisitedCount = max(
            0,
            $totalBooths - $visitedCount
        );

        $progress = $totalBooths > 0
            ? (int) round(
                ($visitedCount / $totalBooths) * 100
            )
            : 0;

        return view('dashboard', compact(
            'user',
            'contingent',
            'activeBooths',
            'visits',
            'visitedBoothIds',
            'totalBooths',
            'visitedCount',
            'notVisitedCount',
            'progress'
        ));
    }

    /**
     * Halaman pemindai QR.
     */
    public function scanner(Request $request)
    {
        $user = $request->user();

        $this->authorizeContingentUser($user->role);

        return view('contingent.scanner', compact('user'));
    }

    /**
     * Halaman daftar booth.
     */
    public function booths(Request $request)
    {
        $user = $request->user();

        $this->authorizeContingentUser($user->role);

        $contingent = $user->contingent;

        $activeBooths = Booth::with('kpm')
            ->where('is_active', true)
            ->orderBy('nama_booth')
            ->get();

        $visitedBoothIds = collect();

        if ($contingent) {
            $visitedBoothIds = BoothVisit::where(
                'contingent_id',
                $contingent->id
            )
                ->whereIn(
                    'booth_id',
                    $activeBooths->pluck('id')
                )
                ->pluck('booth_id')
                ->unique()
                ->values();
        }

        $totalBooths = $activeBooths->count();
        $visitedCount = $visitedBoothIds->count();

        $notVisitedCount = max(
            0,
            $totalBooths - $visitedCount
        );

        $progress = $totalBooths > 0
            ? (int) round(
                ($visitedCount / $totalBooths) * 100
            )
            : 0;

        return view('contingent.booths', compact(
            'user',
            'contingent',
            'activeBooths',
            'visitedBoothIds',
            'totalBooths',
            'visitedCount',
            'notVisitedCount',
            'progress'
        ));
    }

    /**
     * Halaman riwayat kunjungan.
     */
    public function visits(Request $request)
    {
        $user = $request->user();

        $this->authorizeContingentUser($user->role);

        $contingent = $user->contingent;

        $visits = collect();

        if ($contingent) {
            $visits = BoothVisit::with('booth.kpm')
                ->where('contingent_id', $contingent->id)
                ->orderByDesc('visited_at')
                ->get();
        }

        return view('contingent.visits', compact(
            'user',
            'contingent',
            'visits'
        ));
    }

    /**
     * Membatasi halaman kontingen untuk role yang diizinkan.
     */
    private function authorizeContingentUser(string $role): void
    {
        abort_unless(
            in_array(
                $role,
                ['ketua_kontingen', 'ketua_delegasi'],
                true
            ),
            403,
            'Anda tidak memiliki akses ke halaman kontingen.'
        );
    }
}