<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Peminjam extends Authenticatable
{
    use HasFactory;

    protected $table = 'peminjam';
    // `Authenticatable` membuat model ini bisa dipakai oleh sistem auth Laravel
    // `$fillable` menentukan field yang boleh diisi mass-assignment (create/update)
    protected $fillable = ['nama_peminjam', 'kelas', 'jurusan', 'no_hp', 'email', 'password', 'role'];
    // Sembunyikan field sensitif saat model di-convert ke array/json
    protected $hidden = ['password', 'remember_token'];

    public function peminjaman()
    {
        // Relasi 1-to-many: 1 peminjam bisa punya banyak peminjaman
        return $this->hasMany(Peminjaman::class);
    }

    public function isAdmin()
    {
        // Helper sederhana untuk mengecek apakah user ini admin
        return $this->role === 'admin';
    }
}
