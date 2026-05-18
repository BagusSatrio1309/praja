<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class JabatanController extends Controller
{
    public function index(): View
    {
        $jabatans = Jabatan::with('pegawais')->paginate(10);
        return view('admin.jabatans.index', compact('jabatans'));
    }

    public function create(): View
    {
        return view('admin.jabatans.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama_jabatan' => 'required|string|max:255|unique:jabatans',
            'deskripsi' => 'nullable|string'
        ],[
            'nama_jabatan.required' => 'Nama jabatan wajib diisi.',
            'nama_jabatan.unique' => 'Nama jabatan sudah digunakan.',
            'nama_jabatan.max' => 'Nama jabatan maksimal 255 karakter.',
            'deskripsi.string' => 'Deskripsi harus berupa teks.'
        ]);

        Jabatan::create($request->all());

        return redirect()->route('admin.jabatans.index')
            ->with('success', 'Jabatan berhasil ditambahkan.');
    }

    public function show(Jabatan $jabatan): View
    {
        $pegawais = $jabatan->pegawais()->paginate(10);
        return view('admin.jabatans.show', compact('jabatan', 'pegawais'));
    }

    public function edit(Jabatan $jabatan): View
    {
        return view('admin.jabatans.edit', compact('jabatan'));
    }

    public function update(Request $request, Jabatan $jabatan): RedirectResponse
    {
        $request->validate([
            'nama_jabatan' => 'required|string|max:255|unique:jabatans,nama_jabatan,' . $jabatan->id,
            'deskripsi' => 'nullable|string'
        ],[
            'nama_jabatan.required' => 'Nama jabatan wajib diisi.',
            'nama_jabatan.unique' => 'Nama jabatan sudah digunakan.',
            'nama_jabatan.max' => 'Nama jabatan maksimal 255 karakter.',
            'deskripsi.string' => 'Deskripsi harus berupa teks.'
        ]);

        $jabatan->update($request->all());

        return redirect()->route('admin.jabatans.index')
            ->with('success', 'Jabatan berhasil diperbarui.');
    }

    public function destroy(Jabatan $jabatan): RedirectResponse
    {
        if ($jabatan->pegawais()->count() > 0) {
            return redirect()->route('admin.jabatans.index')
                ->with('error', 'Jabatan tidak dapat dihapus karena masih memiliki pegawai.');
        }

        $jabatan->delete();

        return redirect()->route('admin.jabatans.index')
            ->with('success', 'Jabatan berhasil dihapus.');
    }
}