<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contingent;
use App\Models\Kpm;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ContingentController extends Controller
{
    public function index()
    {
        $contingents = Contingent::with(['user', 'kpm'])
            ->latest()
            ->paginate(10);

        return view('admin.contingents.index', compact('contingents'));
    }

    public function create()
    {
        $users = User::whereIn('role', [
            'ketua_kontingen',
            'ketua_delegasi',
        ])->whereDoesntHave('contingent')
          ->orderBy('name')
          ->get();

        $kpms = Kpm::where('is_active', true)
            ->orderBy('nama_kpm')
            ->get();

        return view('admin.contingents.create', compact('users', 'kpms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => [
                'required',
                'exists:users,id',
                Rule::unique('contingents', 'user_id'),
            ],
            'kpm_id' => ['required', 'exists:kpms,id'],
            'nama_kontingen' => ['required', 'string', 'max:255'],
            'nama_ketua' => ['required', 'string', 'max:255'],
            'nomor_telepon' => ['nullable', 'string', 'max:30'],
            'alamat' => ['nullable', 'string', 'max:1000'],
        ]);

        Contingent::create($validated);

        return redirect()
            ->route('admin.contingents.index')
            ->with('success', 'Data kontingen berhasil ditambahkan.');
    }

    public function edit(Contingent $contingent)
    {
        $users = User::whereIn('role', [
            'ketua_kontingen',
            'ketua_delegasi',
        ])
            ->where(function ($query) use ($contingent) {
                $query->whereDoesntHave('contingent')
                    ->orWhere('id', $contingent->user_id);
            })
            ->orderBy('name')
            ->get();

        $kpms = Kpm::where('is_active', true)
            ->orWhere('id', $contingent->kpm_id)
            ->orderBy('nama_kpm')
            ->get();

        return view(
            'admin.contingents.edit',
            compact('contingent', 'users', 'kpms')
        );
    }

    public function update(Request $request, Contingent $contingent)
    {
        $validated = $request->validate([
            'user_id' => [
                'required',
                'exists:users,id',
                Rule::unique('contingents', 'user_id')
                    ->ignore($contingent->id),
            ],
            'kpm_id' => ['required', 'exists:kpms,id'],
            'nama_kontingen' => ['required', 'string', 'max:255'],
            'nama_ketua' => ['required', 'string', 'max:255'],
            'nomor_telepon' => ['nullable', 'string', 'max:30'],
            'alamat' => ['nullable', 'string', 'max:1000'],
        ]);

        $contingent->update($validated);

        return redirect()
            ->route('admin.contingents.index')
            ->with('success', 'Data kontingen berhasil diperbarui.');
    }

    public function destroy(Contingent $contingent)
    {
        $contingent->delete();

        return redirect()
            ->route('admin.contingents.index')
            ->with('success', 'Data kontingen berhasil dihapus.');
    }
}