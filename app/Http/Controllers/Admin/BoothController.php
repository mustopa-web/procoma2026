<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booth;
use App\Models\Kpm;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BoothController extends Controller
{
    public function index()
    {
        $booths = Booth::with('kpm')
            ->latest()
            ->paginate(10);

        return view('admin.booths.index', compact('booths'));
    }

    public function create()
    {
        $kpms = Kpm::where('is_active', true)
            ->orderBy('nama_kpm')
            ->get();

        return view('admin.booths.create', compact('kpms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kpm_id' => [
                'required',
                'integer',
                'exists:kpms,id',
            ],
            'nama_booth' => [
                'required',
                'string',
                'max:255',
            ],
            'lokasi' => [
                'nullable',
                'string',
                'max:255',
            ],
            'is_active' => [
                'required',
                'boolean',
            ],
        ]);

        $validated['qr_token'] = Str::random(40);

        Booth::create($validated);

        return redirect()
            ->route('admin.booths.index')
            ->with('success', 'Booth berhasil ditambahkan.');
    }

    public function edit(Booth $booth)
    {
        $kpms = Kpm::where('is_active', true)
            ->orWhere('id', $booth->kpm_id)
            ->orderBy('nama_kpm')
            ->get();

        return view('admin.booths.edit', compact('booth', 'kpms'));
    }

    public function update(Request $request, Booth $booth)
    {
        $validated = $request->validate([
            'kpm_id' => [
                'required',
                'integer',
                'exists:kpms,id',
            ],
            'nama_booth' => [
                'required',
                'string',
                'max:255',
            ],
            'lokasi' => [
                'nullable',
                'string',
                'max:255',
            ],
            'is_active' => [
                'required',
                'boolean',
            ],
        ]);

        // Token QR lama dipertahankan saat data booth diedit.
        $booth->update($validated);

        return redirect()
            ->route('admin.booths.index')
            ->with('success', 'Data booth berhasil diperbarui.');
    }

    public function destroy(Booth $booth)
    {
        if ($booth->visits()->exists()) {
            return back()->with(
                'error',
                'Booth tidak dapat dihapus karena sudah memiliki data kunjungan.'
            );
        }

        $booth->delete();

        return redirect()
            ->route('admin.booths.index')
            ->with('success', 'Data booth berhasil dihapus.');
    }
}