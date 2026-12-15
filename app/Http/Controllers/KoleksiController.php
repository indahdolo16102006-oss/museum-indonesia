<?php

namespace App\Http\Controllers;

use App\Models\Koleksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KoleksiController extends Controller
{
    // HALAMAN PUBLIK
    public function index(Request $request)
    {
        $search = $request->input('cari');

        $koleksis = Koleksi::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_koleksi', 'like', "%{$search}%")
                      ->orWhere('kategori', 'like', "%{$search}%")
                      ->orWhere('tahun', 'like', "%{$search}%")
                      ->orWhere('asal_koleksi', 'like', "%{$search}%")
                      ->orWhere('lokasi_penyimpanan', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString()
            ->fragment('koleksi');

        return view('koleksi.index', compact('koleksis', 'search'));
    }

    public function show(string $id)
    {
        $koleksi = Koleksi::findOrFail($id);

        return view('koleksi.show', compact('koleksi'));
    }

    // HALAMAN ADMIN
    public function adminIndex(Request $request)
    {
        $search = $request->input('cari');

        $koleksis = Koleksi::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_koleksi', 'like', "%{$search}%")
                      ->orWhere('kategori', 'like', "%{$search}%")
                      ->orWhere('tahun', 'like', "%{$search}%")
                      ->orWhere('asal_koleksi', 'like', "%{$search}%")
                      ->orWhere('lokasi_penyimpanan', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('admin.koleksi.index', compact('koleksis', 'search'));
    }

    public function adminCreate()
    {
        return view('admin.koleksi.create');
    }

    public function adminShow(string $id)
    {
        $koleksi = Koleksi::findOrFail($id);

        return view('admin.koleksi.show', compact('koleksi'));
    }

    public function adminEdit(string $id)
    {
        $koleksi = Koleksi::findOrFail($id);

        return view('admin.koleksi.edit', compact('koleksi'));
    }

    // HALAMAN KONFIRMASI HAPUS
    public function adminHapus(string $id)
    {
        $koleksi = Koleksi::findOrFail($id);

        return view('admin.koleksi.hapus', compact('koleksi'));
    }

    // MENYIMPAN KOLEKSI
    public function store(Request $request)
    {
        $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_koleksi' => 'required|string|max:255',
            'tahun' => 'nullable|integer|min:1000|max:' . date('Y'),
            'kategori' => 'required|string|max:255',
            'lokasi_penyimpanan' => 'required|string|max:255',
            'asal_koleksi' => 'required|string|max:255',
        ]);

        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')
                ->store('koleksi', 'public');
        }

        Koleksi::create($data);

        return redirect()->route('admin.koleksi.index')
            ->with('success', 'Koleksi berhasil ditambahkan.');
    }

    // MEMPERBARUI KOLEKSI
    public function update(Request $request, string $id)
    {
        $koleksi = Koleksi::findOrFail($id);

        $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_koleksi' => 'required|string|max:255',
            'tahun' => 'nullable|integer|min:1000|max:' . date('Y'),
            'kategori' => 'required|string|max:255',
            'lokasi_penyimpanan' => 'required|string|max:255',
            'asal_koleksi' => 'required|string|max:255',
        ]);

        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {
            if ($koleksi->gambar) {
                Storage::disk('public')->delete($koleksi->gambar);
            }

            $data['gambar'] = $request->file('gambar')
                ->store('koleksi', 'public');
        }

        $koleksi->update($data);

        return redirect()->route('admin.koleksi.index')
            ->with('success', 'Koleksi berhasil diperbarui.');
    }

    // MENGHAPUS KOLEKSI
    public function destroy(string $id)
    {
        $koleksi = Koleksi::findOrFail($id);

        if ($koleksi->gambar) {
            Storage::disk('public')->delete($koleksi->gambar);
        }

        $koleksi->delete();

        return redirect()->route('admin.koleksi.index')
            ->with('success', 'Koleksi berhasil dihapus.');
    }
}