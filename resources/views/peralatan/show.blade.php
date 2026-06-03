@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto bg-white rounded-lg shadow overflow-hidden">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-0 lg:gap-6">
        <div class="bg-gray-100 lg:min-h-[400px] flex items-center justify-center p-10 text-gray-400">
            @if($peralatan->gambar)
                <img src="{{ asset('storage/' . $peralatan->gambar) }}" alt="Gambar Barang" class="object-cover h-full w-full">
            @else
                <i class="fas fa-box-open text-6xl"></i>
            @endif
        </div>
        <div class="p-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-3xl font-bold">{{ $peralatan->nama_barang }}</h1>
                    <p class="text-gray-500 mt-1">Kategori: {{ $peralatan->kategori_barang }}</p>
                </div>
                <a href="{{ route('peralatan.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-700">Kembali</a>
            </div>

            <div class="mb-4">
                <p class="text-sm text-gray-500">Stok</p>
                <p class="text-xl font-semibold">{{ $peralatan->stok }}</p>
            </div>

            <div class="mb-4">
                <p class="text-sm text-gray-500">Kondisi</p>
                <p class="mt-2 text-gray-700 leading-relaxed">{{ $peralatan->kondisi_barang ?? '-' }}</p>
            </div>

            <div class="space-y-3 mt-6">
                <div class="flex items-center justify-between px-4 py-3 bg-blue-50 rounded-lg">
                    <span class="text-sm text-blue-700">Dibuat pada</span>
                    <span class="text-sm text-blue-900">{{ $peralatan->created_at->format('d M Y') }}</span>
                </div>
                <div class="flex items-center justify-between px-4 py-3 bg-green-50 rounded-lg">
                    <span class="text-sm text-green-700">Terakhir diperbarui</span>
                    <span class="text-sm text-green-900">{{ $peralatan->updated_at->format('d M Y') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
