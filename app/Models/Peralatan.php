<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peralatan extends Model
{
    use HasFactory;

    protected $table = 'barang';
    // Model ini merepresentasikan tabel `barang` (di DB disebut `barang`)
    // `$fillable` menentukan kolom yang boleh diisi lewat mass-assignment
    protected $fillable = ['nama_barang', 'kategori_barang', 'stok', 'kondisi_barang', 'gambar'];

    public function peminjaman()
    {
        // Relasi 1-to-many: 1 peralatan/ barang bisa dipinjam berkali-kali
        return $this->hasMany(Peminjaman::class, 'barang_id');
    }

    public function isAvailable()
    {
        // Helper untuk memeriksa apakah stok tersedia
        return $this->stok > 0;
    }
}
