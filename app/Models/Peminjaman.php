<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';
    // Tabel untuk menyimpan catatan peminjaman
    // `$fillable` mempermudah create/update mass-assignment
    protected $fillable = ['peminjam_id', 'barang_id', 'tanggal_pinjam', 'tanggal_kembali', 'jumlah_pinjam', 'status_peminjaman'];

    public function peminjam()
    {
        // Relasi: peminjaman dimiliki oleh satu peminjam
        return $this->belongsTo(Peminjam::class);
    }

    public function peralatan()
    {
        // Relasi: peminjaman mengacu ke satu peralatan/ barang via `barang_id`
        return $this->belongsTo(Peralatan::class, 'barang_id');
    }
}
