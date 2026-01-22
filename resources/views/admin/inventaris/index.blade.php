@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-800 text-emerald-700">Daftar Inventaris Masjid</h2>
    <a href="{{ route('admin.inventaris.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-bold shadow-md transition">
        + Tambah Barang
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
    <table class="w-full text-left">
        <thead class="bg-gray-50 text-gray-600 text-xs uppercase">
            <tr>
                <th class="py-4 px-6 font-semibold">Nama Barang</th>
                <th class="py-4 px-6 font-semibold">Jumlah</th>
                <th class="py-4 px-6 font-semibold">Kondisi</th>
                <th class="py-4 px-6 font-semibold">Lokasi</th> </tr>
        </thead>
<tbody class="divide-y divide-gray-100">
    @forelse($items as $item)
    <tr class="hover:bg-gray-50 transition">
        <td class="py-4 px-6 font-medium text-gray-800">{{ $item->nama_barang }}</td>
        <td class="py-4 px-6 text-sm text-gray-600">{{ $item->jumlah }} Unit</td>
        <td class="py-4 px-6 text-sm text-gray-600">{{ $item->kondisi }}</td>
        <td class="py-4 px-6 text-sm text-gray-500">{{ $item->lokasi }}</td> </tr>
    @empty
    <tr>
        <td colspan="4" class="py-12 text-center text-gray-400 italic">Belum ada data inventaris.</td>
    </tr>
    @endforelse
</tbody>
    </table>
</div>
@endsection