@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow-sm border border-gray-100">
    <h3 class="text-2xl font-bold mb-6 text-gray-800">Tambah Inventaris Masjid</h3>

    <form action="{{ route('admin.inventaris.store') }}" method="POST">
        @csrf
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Nama Barang</label>
                <input type="text" name="nama_barang" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2 border" required>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Jumlah</label>
                    <input type="number" name="jumlah" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2 border" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Kondisi</label>
                    <select name="kondisi" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2 border">
                        <option value="Baik">Baik</option>
                        <option value="Rusak Ringan">Rusak Ringan</option>
                        <option value="Perlu Diganti">Perlu Diganti</option>
                    </select>
                </div>
            </div>

            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700">Lokasi Barang</label>
                <input type="text" name="lokasi" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2 border" required placeholder="Contoh: Gudang atau Ruang Utama">
            </div>

            <button type="submit" class="w-full bg-emerald-600 text-white py-3 rounded-xl font-bold hover:bg-emerald-700 transition">
                Simpan Barang
            </button>
        </div>
    </form>
</div>
@endsection