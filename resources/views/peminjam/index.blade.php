@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Data Peminjam</h1>
    <p class="text-sm text-gray-600">Data peminjam hanya dapat dibuat melalui seeder dan tidak bisa diubah dari antarmuka.</p>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr class="text-left">
                <th class="px-6 py-3">No</th>
                <th class="px-6 py-3">Nama</th>
                <th class="px-6 py-3">Kelas</th>
                <th class="px-6 py-3">Jurusan</th>
                <th class="px-6 py-3">No HP</th>
                <th class="px-6 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @foreach($peminjam as $item)
            <tr>
                <td class="px-6 py-4">{{ $loop->iteration }}</td>
                <td class="px-6 py-4">{{ $item->nama_peminjam }}</td>
                <td class="px-6 py-4">{{ $item->kelas ?? '-' }}</td>
                <td class="px-6 py-4">{{ $item->jurusan ?? '-' }}</td>
                <td class="px-6 py-4">{{ $item->no_hp ?? '-' }}</td>
                <td class="px-6 py-4">
                    <a href="{{ route('peminjam.show', $item->id) }}" class="text-blue-600 hover:text-blue-800">
                        <i class="fas fa-eye"></i>
                    </a>
                </td>
             </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $peminjam->links() }}
</div>
@endsection
