<?php

namespace App\Http\Controllers;

use App\Models\Peralatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PeralatanController extends Controller
{
    public function index()
    {
        $peralatan = Peralatan::withCount(['peminjaman as active_peminjaman_count' => function ($query) {
            $query->where('status_peminjaman', 'dipinjam');
        }])->latest()->paginate(10);
        return view('peralatan.index', compact('peralatan'));
    }

    public function create()
    {
        return view('peralatan.create');
    }

    public function store(Request $request)
    {
        // Validasi input yang dikirim dari form create peralatan
        // Aturan validasi memastikan tipe dan batas ukuran file gambar
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori_barang' => 'nullable|string|max:255',
            'stok' => 'required|integer|min:0',
            'kondisi_barang' => 'nullable|string|max:255',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Ambil hanya field yang kita perlukan untuk disimpan
        $data = $request->only(['nama_barang','kategori_barang','stok','kondisi_barang']);
        if ($request->hasFile('gambar')) {
            // Jika ada file gambar, simpan ke disk `public/peralatan` dan simpan path-nya
            $data['gambar'] = $request->file('gambar')->store('peralatan', 'public');
        }

        // Simpan record baru ke database (mass assignment via $fillable di model)
        Peralatan::create($data);
        // Redirect kembali ke daftar peralatan dengan pesan sukses
        return redirect()->route('peralatan.index')->with('success', 'Peralatan berhasil ditambahkan');
    }

    public function show(Peralatan $peralatan)
    {
        return view('peralatan.show', compact('peralatan'));
    }

    public function edit(Peralatan $peralatan)
    {
        return view('peralatan.edit', compact('peralatan'));
    }

    public function update(Request $request, Peralatan $peralatan)
    {
        // Validasi input edit
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori_barang' => 'nullable|string|max:255',
            'stok' => 'required|integer|min:0',
            'kondisi_barang' => 'nullable|string|max:255',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Ambil field yang boleh diupdate
        $data = $request->only(['nama_barang','kategori_barang','stok','kondisi_barang']);
        if ($request->hasFile('gambar')) {
            // Hapus file lama dari storage jika ada, agar tidak menumpuk file tak terpakai
            if ($peralatan->gambar) {
                Storage::disk('public')->delete($peralatan->gambar);
            }
            // Simpan gambar baru dan simpan path ke database
            $data['gambar'] = $request->file('gambar')->store('peralatan', 'public');
        }

        // Update record di database
        $peralatan->update($data);
        return redirect()->route('peralatan.index')->with('success', 'Peralatan berhasil diupdate');
    }

    public function destroy(Peralatan $peralatan)
    {
        if ($peralatan->peminjaman()->where('status_peminjaman', 'dipinjam')->exists()) {
            return redirect()->route('peralatan.index')
                ->with('error', 'Peralatan tidak bisa dihapus karena sedang dipinjam');
        }

        if ($peralatan->gambar) {
            Storage::disk('public')->delete($peralatan->gambar);
        }
        $peralatan->delete();
        return redirect()->route('peralatan.index')->with('success', 'Peralatan berhasil dihapus');
    }
}
