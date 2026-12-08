<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booth;
use App\Models\BoothVisit;
use Illuminate\Http\Request;

class BoothVisitController extends Controller
{
    public function index(Request $request)
    {
        $booths = Booth::with('kpm')
            ->orderBy('nama_booth')
            ->get();

        $query = BoothVisit::with([
            'booth.kpm',
            'contingent.user',
            'contingent.kpm',
        ])->latest('visited_at');

        if ($request->filled('booth_id')) {
            $query->where('booth_id', $request->booth_id);
        }

        $visits = $query->paginate(15)->withQueryString();

        $totalVisits = BoothVisit::count();

        $totalBooths = Booth::count();

        $totalContingents = BoothVisit::distinct('contingent_id')
            ->count('contingent_id');

        return view('admin.visits.index', compact(
            'booths',
            'visits',
            'totalVisits',
            'totalBooths',
            'totalContingents'
        ));
    }
}

