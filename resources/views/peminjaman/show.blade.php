@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto bg-white rounded-lg shadow overflow-hidden">
    <div class="p-6 border-b border-gray-200">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold">Detail Peminjaman</h1>
                <p class="text-gray-500 mt-1">Informasi lengkap tentang transaksi peminjaman</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('peminjaman.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-700">Kembali</a>
                <a href="{{ route('peminjaman.edit', $peminjaman->id) }}" class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600">Edit</a>
            </div>
        </div>
    </div>

    <div class="p-6 grid grid-cols-1 gap-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-gray-50 rounded-lg p-5 border border-gray-200">
                <p class="text-sm text-gray-500">Peminjam</p>
                <p class="text-lg font-semibold text-gray-900">{{ $peminjaman->peminjam->nama_peminjam }}</p>
                <p class="text-sm text-gray-600">{{ $peminjaman->peminjam->kelas }} - {{ $peminjaman->peminjam->jurusan }}</p>
                <p class="text-sm text-gray-600">{{ $peminjaman->peminjam->no_hp ?? '-' }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-5 border border-gray-200">
                <p class="text-sm text-gray-500">Peralatan</p>
                <p class="text-lg font-semibold text-gray-900">{{ $peminjaman->peralatan->nama_barang }}</p>
                <p class="text-sm text-gray-600">Kategori: {{ $peminjaman->peralatan->kategori_barang }}</p>
                <p class="text-sm text-gray-600">Stok saat ini: {{ $peminjaman->peralatan->stok }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-lg p-5 border border-gray-200 shadow-sm">
                <p class="text-sm text-gray-500">Tanggal Pinjam</p>
                <p class="text-lg font-semibold text-gray-900">{{ $peminjaman->tanggal_pinjam }}</p>
            </div>
            <div class="bg-white rounded-lg p-5 border border-gray-200 shadow-sm">
                <p class="text-sm text-gray-500">Tanggal Kembali</p>
                <p class="text-lg font-semibold text-gray-900">{{ $peminjaman->tanggal_kembali ?? '-' }}</p>
            </div>
            <div class="bg-white rounded-lg p-5 border border-gray-200 shadow-sm">
                <p class="text-sm text-gray-500">Status</p>
                @if($peminjaman->status_peminjaman === 'dipinjam')
                    <span class="inline-block mt-2 bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm">Dipinjam</span>
                @elseif($peminjaman->status_peminjaman === 'terlambat')
                    <span class="inline-block mt-2 bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm">Terlambat</span>
                @else
                    <span class="inline-block mt-2 bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">Dikembalikan</span>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-lg p-5 border border-gray-200 shadow-sm">
            <p class="text-sm text-gray-500">Jumlah Pinjam</p>
            <p class="mt-2 text-gray-700">{{ $peminjaman->jumlah_pinjam }}</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-lg p-5 border border-gray-200 shadow-sm">
                <p class="text-sm text-gray-500">ID Peminjaman</p>
                <p class="text-lg font-semibold text-gray-900">{{ $peminjaman->id }}</p>
            </div>
            <div class="bg-white rounded-lg p-5 border border-gray-200 shadow-sm">
                <p class="text-sm text-gray-500">Dibuat pada</p>
                <p class="text-lg font-semibold text-gray-900">{{ $peminjaman->created_at->format('d M Y H:i') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
