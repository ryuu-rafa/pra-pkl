<?php

namespace App\Exports;

use App\Models\Peminjaman;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PeminjamanExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Peminjaman::with(['peminjam', 'peralatan'])->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Peminjam',
            'Peralatan',
            'Tanggal Pinjam',
            'Tanggal Kembali',
            'Jumlah',
            'Status',
        ];
    }

    public function map($peminjaman): array
    {
        return [
            $peminjaman->id,
            $peminjaman->peminjam->nama_peminjam,
            $peminjaman->peralatan->nama_barang,
            $peminjaman->tanggal_pinjam,
            $peminjaman->tanggal_kembali ?? '-',
            $peminjaman->jumlah_pinjam,
            ucfirst($peminjaman->status_peminjaman),
        ];
    }
}
