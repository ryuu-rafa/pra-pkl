<?php

namespace App\Http\Controllers;

use App\Models\Peminjam;
use App\Models\Peralatan;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $status = $request->status;

        // Mulai query dengan eager loading relasi untuk mengurangi jumlah query
        $query = Peminjaman::with(['peminjam', 'peralatan']);

        // Jika bukan admin, batasi hasil hanya untuk peminjam yang sedang login
        if (!auth()->user()->isAdmin()) {
            $query->where('peminjam_id', auth()->id());
        }

        // Terapkan filter pencarian dan status jika ada, lalu paginate
        $peminjaman = $query
            ->when($search, function ($query, $search) {
                $query->whereHas('peminjam', function ($q) use ($search) {
                    $q->where('nama_peminjam', 'like', "%{$search}%");
                })->orWhereHas('peralatan', function ($q) use ($search) {
                    $q->where('nama_barang', 'like', "%{$search}%");
                });
            })
            ->when($status, function ($query, $status) {
                $query->where('status_peminjaman', $status);
            })
            ->latest()
            ->paginate(10);

        return view('peminjaman.index', compact('peminjaman', 'search', 'status'));
    }

    public function create()
    {
        $peralatan = Peralatan::all();

        // Ambil daftar peralatan untuk dipilih saat membuat peminjaman
        // Jika admin, tampilkan semua peminjam sehingga admin bisa membuat peminjaman untuk siapa saja
        if (auth()->user()->isAdmin()) {
            $peminjam = Peminjam::all();
        } else {
            // Bukan admin hanya melihat dirinya sendiri sebagai pilihan
            $peminjam = Peminjam::where('id', auth()->id())->get();
        }

        return view('peminjaman.create', compact('peminjam', 'peralatan'));
    }

    public function store(Request $request)
    {
        $validationRules = [
            'barang_id' => 'required|exists:barang,id',
            'tanggal_pinjam' => 'required|date',
            'jumlah_pinjam' => 'required|integer|min:1',
        ];

        // Admin bisa pilih peminjam; user hanya bisa untuk diri sendiri
        if (auth()->user()->isAdmin()) {
            $validationRules['peminjam_id'] = 'required|exists:peminjam,id';
        }

        $request->validate($validationRules);

        // Gunakan transaction untuk menjamin konsistensi stok + peminjaman
        DB::beginTransaction();
        try {
            // Ambil data barang untuk cek stok
            $barang = Peralatan::find($request->barang_id);
            if (!$barang || $barang->stok < $request->jumlah_pinjam) {
                // Jika stok tidak cukup, kembalikan error ke form
                return back()->withErrors(['barang_id' => 'Stok barang tidak mencukupi']);
            }

            // Tentukan peminjam_id: jika admin dapat memilih, jika user gunakan id sendiri
            $peminjam_id = auth()->user()->isAdmin() ? $request->peminjam_id : auth()->id();

            // Simpan record peminjaman baru
            Peminjaman::create([
                'peminjam_id' => $peminjam_id,
                'barang_id' => $request->barang_id,
                'tanggal_pinjam' => $request->tanggal_pinjam,
                'jumlah_pinjam' => $request->jumlah_pinjam,
                'status_peminjaman' => 'dipinjam',
            ]);

            // Kurangi stok barang sesuai jumlah yang dipinjam
            $barang->decrement('stok', $request->jumlah_pinjam);
            DB::commit();

            return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil ditambahkan');
        } catch (\Exception $e) {
            // Jika error, rollback agar stok & peminjaman konsisten
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }

    public function show(Peminjaman $peminjaman)
    {
        // Periksa hak akses: hanya admin atau pemilik peminjaman yang bisa melihat
        if (!auth()->user()->isAdmin() && $peminjaman->peminjam_id !== auth()->id()) {
            abort(403, 'Anda tidak berhak mengakses peminjaman ini');
        }
        return view('peminjaman.show', compact('peminjaman'));
    }

    public function edit(Peminjaman $peminjaman)
    {
        // Periksa hak akses edit
        if (!auth()->user()->isAdmin() && $peminjaman->peminjam_id !== auth()->id()) {
            abort(403, 'Anda tidak berhak mengedit peminjaman ini');
        }
        // Ambil daftar peminjam + peralatan untuk opsi di form edit
        $peminjam = Peminjam::all();
        $peralatan = Peralatan::all();
        return view('peminjaman.edit', compact('peminjaman', 'peminjam', 'peralatan'));
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        // Hak akses: hanya admin atau pemilik boleh update
        if (!auth()->user()->isAdmin() && $peminjaman->peminjam_id !== auth()->id()) {
            abort(403, 'Anda tidak berhak mengubah peminjaman ini');
        }

        // Aturan validasi; non-admin tidak boleh mengubah peminjam_id
        $validationRules = [
            'barang_id' => 'required|exists:barang,id',
            'tanggal_pinjam' => 'required|date',
            'status_peminjaman' => 'required|in:dipinjam,dikembalikan,terlambat',
            'tanggal_kembali' => 'nullable|date',
            'jumlah_pinjam' => 'required|integer|min:1',
        ];

        if (auth()->user()->isAdmin()) {
            $validationRules['peminjam_id'] = 'required|exists:peminjam,id';
        }

        $request->validate($validationRules);

        // Simpan status/jumlah lama untuk mengecek perubahan status
        $oldStatus = $peminjaman->status_peminjaman;
        $oldJumlah = $peminjaman->jumlah_pinjam;

        // Ambil field yang boleh diupdate dari request
        $updateData = $request->only(['barang_id','tanggal_pinjam','tanggal_kembali','jumlah_pinjam','status_peminjaman']);
        if (auth()->user()->isAdmin()) {
            $updateData['peminjam_id'] = $request->peminjam_id;
        }

        // Lakukan update
        $peminjaman->update($updateData);

        // Jika status berubah menjadi 'dikembalikan' dari status bukan 'dikembalikan', restore stok
        if ($oldStatus !== 'dikembalikan' && $peminjaman->status_peminjaman === 'dikembalikan') {
            $peminjaman->peralatan->increment('stok', $peminjaman->jumlah_pinjam);
        }
        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil diupdate');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        // Hak akses hapus: hanya admin atau pemilik
        if (!auth()->user()->isAdmin() && $peminjaman->peminjam_id !== auth()->id()) {
            abort(403, 'Anda tidak berhak menghapus peminjaman ini');
        }

        // Hapus hanya boleh jika peminjaman sudah selesai/dikembalikan
        if ($peminjaman->status_peminjaman !== 'dikembalikan') {
            return redirect()->route('peminjaman.index')
                ->with('error', 'Peminjaman hanya bisa dihapus setelah status dikembalikan');
        }

        $peminjaman->delete();
        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dihapus');
    }

    public function kembalikan($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        // Periksa hak akses: hanya admin atau peminjam yang sama
        if (!auth()->user()->isAdmin() && $peminjaman->peminjam_id !== auth()->id()) {
            abort(403, 'Anda tidak berhak mengembalikan peminjaman ini');
        }

        // Gunakan transaction untuk update status + restore stok
        DB::beginTransaction();
        try {
            $peminjaman->update([
                'status_peminjaman' => 'dikembalikan',
                'tanggal_kembali' => now()->toDateString(),
            ]);
            // Tambahkan stok kembali sesuai jumlah yang dipinjam
            $peminjaman->peralatan->increment('stok', $peminjaman->jumlah_pinjam);
            DB::commit();

            return redirect()->route('peminjaman.index')->with('success', 'Barang berhasil dikembalikan');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan']);
        }
    }
}
