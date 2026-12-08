<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kpm;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class KpmController extends Controller
{
    /**
     * Membuat kode KPM otomatis dari nama universitas.
     * Contoh: Universitas Cipasung menjadi KPM-UC.
     */
    private function generateKodeKpm(string $namaUniversitas): string
    {
        $namaUniversitas = trim($namaUniversitas);

        $words = preg_split('/\s+/', $namaUniversitas);
        $initials = '';

        foreach ($words as $word) {
            $word = preg_replace('/[^a-zA-Z0-9]/', '', $word);

            if ($word !== '') {
                $initials .= strtoupper(substr($word, 0, 1));
            }
        }

        $initials = $initials !== '' ? $initials : 'KPM';
        $baseCode = 'KPM-' . $initials;

        $kode = $baseCode;
        $number = 2;

        while (Kpm::where('kode_kpm', $kode)->exists()) {
            $kode = $baseCode . '-' . str_pad((string) $number, 3, '0', STR_PAD_LEFT);
            $number++;
        }

        return $kode;
    }

    public function index()
    {
        $kpms = Kpm::latest()->paginate(10);

        return view('admin.kpms.index', compact('kpms'));
    }

    public function create()
    {
        return view('admin.kpms.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kpm' => ['required', 'string', 'max:255'],
            'nama_universitas' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
        ]);

        $validated['kode_kpm'] = $this->generateKodeKpm(
            $validated['nama_universitas']
        );

        Kpm::create($validated);

        return redirect()
            ->route('admin.kpms.index')
            ->with('success', 'Data KPM berhasil ditambahkan dengan kode otomatis.');
    }

    public function edit(Kpm $kpm)
    {
        return view('admin.kpms.edit', compact('kpm'));
    }

    public function update(Request $request, Kpm $kpm)
    {
        $validated = $request->validate([
            'nama_kpm' => ['required', 'string', 'max:255'],
            'nama_universitas' => ['required', 'string', 'max:255'],
            'kode_kpm' => [
                'required',
                'string',
                'max:255',
                'alpha_dash',
                Rule::unique('kpms', 'kode_kpm')->ignore($kpm->id),
            ],
            'deskripsi' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
        ]);

        $kpm->update($validated);

        return redirect()
            ->route('admin.kpms.index')
            ->with('success', 'Data KPM berhasil diperbarui.');
    }

    public function destroy(Kpm $kpm)
    {
        if ($kpm->booths()->exists()) {
            return back()->with(
                'error',
                'KPM tidak dapat dihapus karena masih memiliki booth.'
            );
        }

        $kpm->delete();

        return redirect()
            ->route('admin.kpms.index')
            ->with('success', 'Data KPM berhasil dihapus.');
    }
}
