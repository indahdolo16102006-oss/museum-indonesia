<?php

namespace App\Http\Controllers;

use App\Models\ProfilMuseum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfilMuseumController extends Controller
{
    // HALAMAN PROFIL MUSEUM UNTUK PENGUNJUNG
    public function index()
    {
        $profil = ProfilMuseum::first();

        return view('profil.index', compact('profil'));
    }

    // HALAMAN EDIT PROFIL UNTUK ADMIN
    public function edit()
    {
        $profil = ProfilMuseum::first();

        return view('admin.profil.edit', compact('profil'));
    }

    // SIMPAN PERUBAHAN PROFIL MUSEUM
    public function update(Request $request)
    {
        $validated = $request->validate([
            'nama_museum' => 'required|string|max:255',
            'sejarah' => 'nullable|string',
            'deskripsi' => 'nullable|string',
            'visi' => 'nullable|string',
            'misi' => 'nullable|string',
            'alamat' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'telepon' => 'nullable|string|max:30',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $profil = ProfilMuseum::first();

        if (!$profil) {
            $profil = new ProfilMuseum();
        }

        if ($request->hasFile('foto')) {
            if ($profil->foto) {
                Storage::disk('public')->delete($profil->foto);
            }

            $validated['foto'] = $request->file('foto')
                ->store('profil-museum', 'public');
        }

        $profil->fill($validated);
        $profil->save();

        return redirect()
            ->route('admin.profil.edit')
            ->with('success', 'Profil museum berhasil diperbarui.');
    }
}
