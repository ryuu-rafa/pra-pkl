<?php

namespace App\Http\Controllers;

use App\Models\Peminjam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PeminjamController extends Controller
{
    public function index()
    {
        // Ambil daftar peminjam terbaru, lalu paginate 10 per halaman
        $peminjam = Peminjam::latest()->paginate(10);
        // Tampilkan view index dan kirimkan data `peminjam`
        return view('peminjam.index', compact('peminjam'));
    }

    public function show(Peminjam $peminjam)
    {
        // Tampilkan detail peminjam. View akan menampilkan relasi peminjaman.
        return view('peminjam.show', compact('peminjam'));
    }
}
