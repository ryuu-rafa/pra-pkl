@extends('layouts.app')

@section('content')
<div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold">Detail Peminjam</h1>
        <p class="text-mediumGray">Informasi lengkap tentang peminjam.</p>
    </div>
    <a href="{{ route('peminjam.index') }}" class="mt-4 md:mt-0 bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="p-6 space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-sm text-mediumGray">Nama</p>
                <p class="mt-1 text-lg font-semibold text-darkGray">{{ $peminjam->nama_peminjam }}</p>
            </div>
            <div>
                <p class="text-sm text-mediumGray">Email</p>
                <p class="mt-1 text-lg font-semibold text-darkGray">{{ $peminjam->kelas ?? '-' }}</p>
            </div>
            <div>
                <p class="text-sm text-mediumGray">No HP</p>
                <p class="mt-1 text-lg font-semibold text-darkGray">{{ $peminjam->no_hp ?? '-' }}</p>
            </div>
            <div>
                <p class="text-sm text-mediumGray">Role</p>
                <p class="mt-1 text-lg font-semibold text-darkGray">
                    @if($peminjam->role === 'admin')
                        Admin
                    @else
                        User
                    @endif
                </p>
            </div>
            <div class="md:col-span-2">
                <p class="text-sm text-mediumGray">Alamat</p>
                <p class="mt-1 text-lg font-semibold text-darkGray">{{ $peminjam->alamat ?? '-' }}</p>
            </div>
            <div>
                <p class="text-sm text-mediumGray">Dibuat pada</p>
                <p class="mt-1 text-darkGray">{{ $peminjam->created_at->format('d/m/Y H:i') }}</p>
            </div>
            <div>
                <p class="text-sm text-mediumGray">Terakhir diubah</p>
                <p class="mt-1 text-darkGray">{{ $peminjam->updated_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>
    </div>
</div>

<div class="mt-6 bg-white rounded-lg shadow overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-xl font-semibold">Peminjaman Terkait</h2>
    </div>
    <div class="p-6">
        @if($peminjam->peminjaman->count())
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-gray-200">
                            <th class="px-4 py-3">ID</th>
                            <th class="px-4 py-3">Tanggal Pinjam</th>
                            <th class="px-4 py-3">Tanggal Kembali</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($peminjam->peminjaman as $item)
                        <tr>
                            <td class="px-4 py-3 font-semibold text-darkGray">{{ $item->id }}</td>
                            <td class="px-4 py-3 text-darkGray">{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-darkGray">{{ $item->tanggal_kembali ? \Carbon\Carbon::parse($item->tanggal_kembali)->format('d/m/Y') : '-' }}</td>
                            <td class="px-4 py-3">
                                @if($item->status === 'dipinjam')
                                    <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-sm">Dipinjam</span>
                                @else
                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm">Dikembalikan</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-darkGray">{{ $item->keterangan ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-mediumGray">Belum ada data peminjaman untuk peminjam ini.</p>
        @endif
    </div>
</div>
@endsection
