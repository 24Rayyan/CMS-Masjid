@extends('layouts.admin')

@section('content')
<div class="max-w-6xl mx-auto py-8 px-4">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
        <div>
            <h2 class="text-3xl font-bold text-gray-800 tracking-tight">Daftar Inventaris Masjid</h2>
            <p class="text-gray-500 mt-1">Pantau dan kelola aset inventaris umat secara transparan.</p>
        </div>
        <a href="{{ route('admin.inventaris.create') }}" class="inline-flex items-center bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 px-6 rounded-2xl shadow-lg shadow-emerald-100 transition-all transform hover:-translate-y-1">
            <i class="fas fa-plus mr-2"></i> Tambah Barang
        </a>
    </div>

    {{-- Notifikasi Sukses --}}
    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-2xl mb-8 flex items-center shadow-sm">
        <i class="fas fa-check-circle mr-3"></i>
        <span class="font-medium">{{ session('success') }}</span>
    </div>
    @endif

    {{-- Statistik Aset (Ide Gila) --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <div class="bg-gradient-to-br from-emerald-500 to-teal-600 p-6 rounded-[2rem] text-white shadow-lg relative overflow-hidden">
            <p class="text-[10px] font-black uppercase tracking-widest opacity-70">Total Unit Aset</p>
            <h3 class="text-4xl font-bold mt-2">{{ number_format($stats['total_item'] ?? 0) }}</h3>
            <i class="fas fa-boxes absolute -right-2 -bottom-2 text-6xl opacity-20"></i>
        </div>
        
        <div class="bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm relative overflow-hidden">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Aset Bermasalah</p>
            <h3 class="text-4xl font-bold mt-2 text-red-500">{{ $stats['rusak'] ?? 0 }} <span class="text-sm font-medium text-slate-300">Unit</span></h3>
            <i class="fas fa-tools absolute -right-2 -bottom-2 text-6xl text-slate-50"></i>
        </div>
        
        <div class="bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm relative overflow-hidden">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Estimasi Nilai Aset</p>
            <h3 class="text-2xl font-bold mt-3 text-slate-700">Rp {{ number_format($stats['total_nilai'] ?? 0, 0, ',', '.') }}</h3>
            <i class="fas fa-hand-holding-usd absolute -right-2 -bottom-2 text-6xl text-slate-50"></i>
        </div>
    </div>

    {{-- Tabel Utama --}}
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50">
                        <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Nama Barang</th>
                        <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Jumlah</th>
                        <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Kondisi</th>
                        <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Lokasi</th>
                        <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($inventaris as $item)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="p-6">
                            <div class="font-bold text-slate-700">{{ $item->nama_barang }}</div>
                            <div class="text-[10px] text-slate-400 font-mono">ID: #INV-{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</div>
                        </td>
                        <td class="p-6 text-center">
                            <span class="bg-slate-100 text-slate-600 px-3 py-1 rounded-lg font-bold text-xs">{{ $item->jumlah }} Unit</span>
                        </td>
                        <td class="p-6 text-center">
                            @php
                                $color = $item->kondisi == 'Baik' ? 'emerald' : ($item->kondisi == 'Rusak Ringan' ? 'amber' : 'red');
                            @endphp
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-{{ $color }}-50 text-{{ $color }}-600 border border-{{ $color }}-100 shadow-sm">
                                <span class="w-1.5 h-1.5 rounded-full bg-{{ $color }}-500 mr-2"></span>
                                {{ $item->kondisi }}
                            </span>
                        </td>
                        <td class="p-6 font-medium text-slate-500 text-sm">
                            <i class="fas fa-map-marker-alt text-emerald-500 mr-1 opacity-50"></i> {{ $item->lokasi ?? '-' }}
                        </td>
                        <td class="p-6">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.inventaris.edit', $item->id) }}" class="w-9 h-9 flex items-center justify-center rounded-xl bg-slate-50 text-slate-400 hover:bg-amber-50 hover:text-amber-600 transition shadow-sm" title="Edit Data">
                                    <i class="fas fa-edit text-xs"></i>
                                </a>
                                <form action="{{ route('admin.inventaris.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus aset ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="w-9 h-9 flex items-center justify-center rounded-xl bg-slate-50 text-slate-400 hover:bg-red-50 hover:text-red-600 transition shadow-sm" title="Hapus Data">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-12 text-center">
                            <div class="flex flex-col items-center">
                                <i class="fas fa-box-open text-5xl text-slate-100 mb-4"></i>
                                <p class="text-slate-400 italic">Belum ada data inventaris terdaftar.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="mt-8 flex justify-center">
        {{ $inventaris->links() }}
    </div>
</div>
@endsection