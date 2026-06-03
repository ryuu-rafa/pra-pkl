@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <h1 class="text-2xl font-bold mb-6">Tambah Peralatan</h1>

    <form action="{{ route('peralatan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-gray-700 mb-2">Nama Barang</label>
                <input type="text" name="nama_barang" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500" required>
            </div>
            <div>
                <label class="block text-gray-700 mb-2">Kategori</label>
                <input type="text" name="kategori_barang" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500">
            </div>
            <div>
                <label class="block text-gray-700 mb-2">Stok</label>
                <input type="number" name="stok" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500" value="0" required>
            </div>
            <div>
                <label class="block text-gray-700 mb-2">Kondisi</label>
                <input type="text" name="kondisi_barang" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500">
            </div>
            <div>
                <label class="block text-gray-700 mb-2">Gambar Barang</label>
                <input id="gambarInput" type="file" name="gambar" accept="image/*" class="w-full text-gray-700">
                <div class="mt-4">
                    <img id="gambarPreview" src="#" alt="Preview Gambar" class="hidden w-48 h-48 object-cover rounded-lg border border-gray-200" />
                </div>
            </div>
        </div>
        <div class="mt-6">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Simpan</button>
            <a href="{{ route('peralatan.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-700 ml-2">Batal</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const input = document.getElementById('gambarInput');
        const preview = document.getElementById('gambarPreview');

        if (!input || !preview) {
            return;
        }

        input.addEventListener('change', function () {
            const file = this.files[0];
            if (!file) {
                preview.src = '#';
                preview.classList.add('hidden');
                return;
            }

            const reader = new FileReader();
            reader.onload = function (event) {
                preview.src = event.target.result;
                preview.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        });
    });
</script>
@endpush
@endsection
