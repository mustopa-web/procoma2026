<?php

namespace App\Http\Controllers;

use App\Models\Booth;
use App\Models\BoothVisit;
use Illuminate\Http\Request;

class ContingentPagesController extends Controller
{
    public function booths(Request $request)
    {
        $user = $request->user();
        $contingent = $user->contingent;

        abort_unless(
            in_array($user->role, ['ketua_kontingen', 'ketua_delegasi'], true),
            403,
            'Halaman ini khusus ketua kontingen dan ketua delegasi.'
        );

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
                ->whereIn('booth_id', $activeBooths->pluck('id'))
                ->pluck('booth_id')
                ->unique()
                ->values();
        }

        $totalBooths = $activeBooths->count();
        $visitedCount = $visitedBoothIds->count();
        $notVisitedCount = max(0, $totalBooths - $visitedCount);

        $progress = $totalBooths > 0
            ? round(($visitedCount / $totalBooths) * 100)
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

    public function visits(Request $request)
    {
        $user = $request->user();

        abort_unless(
            in_array($user->role, ['ketua_kontingen', 'ketua_delegasi'], true),
            403,
            'Halaman ini khusus ketua kontingen dan ketua delegasi.'
        );

        $contingent = $user->contingent;

        $visits = collect();

        if ($contingent) {
            $visits = BoothVisit::with('booth.kpm')
                ->where('contingent_id', $contingent->id)
                ->whereHas('booth', function ($query) {
                    $query->where('is_active', true);
                })
                ->orderByDesc('visited_at')
                ->get();
        }

        return view('contingent.visits', compact(
            'user',
            'contingent',
            'visits'
        ));
    }
}