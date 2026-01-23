@extends('layouts.admin')

@section('content')
{{-- Header: Manajemen, Search, dan Tambah Sejajar --}}
<div class="flex flex-col lg:flex-row justify-between items-center mb-10 gap-4">
    <h2 class="text-2xl font-black text-slate-800 tracking-tighter whitespace-nowrap">Manajemen Agenda Masjid</h2>
    
    <div class="flex items-center gap-3 w-full lg:w-auto">
        {{-- Input Search Sejajar --}}
        <form action="{{ route('admin.agenda.index') }}" method="GET" class="relative flex-grow lg:flex-none">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kegiatan..." 
                   class="w-full lg:w-72 pl-11 pr-4 py-2.5 bg-white border border-slate-200 rounded-2xl text-sm focus:ring-2 focus:ring-emerald-500 transition shadow-sm">
            <i class="fas fa-search absolute left-4 top-3.5 text-slate-400 text-xs"></i>
        </form>
        
        {{-- Tombol Tambah Sejajar --}}
        <a href="{{ route('admin.agenda.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-2xl text-sm font-black transition flex items-center shadow-lg shadow-emerald-100 whitespace-nowrap">
            <i class="fas fa-plus mr-2 text-xs"></i> Tambah Agenda Baru
        </a>
    </div>
</div>

{{-- Highlight Card Terdekat (Tetap dipertahankan untuk fungsionalitas) --}}
@if($agendaTerdekat)
<div class="mb-10">
    <div class="bg-slate-900 rounded-[2.5rem] p-8 text-white relative overflow-hidden shadow-2xl shadow-slate-200">
        <div class="relative z-10 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center gap-6">
                <div class="bg-emerald-500 p-4 rounded-3xl shadow-lg shadow-emerald-500/50">
                    <i class="fas fa-clock text-2xl"></i>
                </div>
                <div>
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-emerald-400 mb-1">Agenda Terdekat</p>
                    <h3 class="text-2xl font-black tracking-tight">{{ $agendaTerdekat->nama_kegiatan }}</h3>
                </div>
            </div>
            <div class="bg-white/10 backdrop-blur-md px-6 py-4 rounded-2xl border border-white/10 text-center">
                <p class="text-[9px] font-black uppercase mb-1 opacity-60">Lokasi</p>
                <p class="font-bold text-emerald-400">{{ $agendaTerdekat->lokasi }}</p>
            </div>
        </div>
        <div class="absolute -right-10 -bottom-10 h-64 w-64 bg-emerald-500/10 rounded-full blur-3xl"></div>
    </div>
</div>
@endif

{{-- Tabel dengan Gaya Ikon Tanggal --}}
<div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50/50 border-b border-slate-100">
                <tr>
                    <th class="py-5 px-8 text-[10px] font-black uppercase text-slate-400 tracking-widest">Waktu & Tanggal</th>
                    <th class="py-5 px-8 text-[10px] font-black uppercase text-slate-400 tracking-widest">Kegiatan</th>
                    <th class="py-5 px-8 text-[10px] font-black uppercase text-slate-400 tracking-widest">Penceramah</th>
                    <th class="py-5 px-8 text-[10px] font-black uppercase text-slate-400 tracking-widest">Lokasi</th>
                    <th class="py-5 px-8 text-[10px] font-black uppercase text-slate-400 tracking-widest text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($agendas as $agenda)
                <tr class="hover:bg-emerald-50/30 transition-all group">
                    <td class="py-6 px-8">
                        <div class="flex items-center gap-4">
                            {{-- Gaya Ikon Tanggal Sesuai Gambar --}}
                            <div class="flex flex-col items-center justify-center min-w-[50px]">
                                <span class="text-[10px] font-black uppercase text-emerald-600 leading-none mb-1">{{ date('M', strtotime($agenda->waktu_mulai)) }}</span>
                                <span class="text-2xl font-black text-slate-800 leading-none">{{ date('d', strtotime($agenda->waktu_mulai)) }}</span>
                            </div>
                            <div class="border-l border-slate-200 pl-4">
                                <span class="text-xs font-black text-slate-400 uppercase tracking-tighter">{{ date('Y', strtotime($agenda->waktu_mulai)) }}</span><br>
                                <span class="text-[10px] font-bold text-emerald-500">{{ date('H:i', strtotime($agenda->waktu_mulai)) }} WIB</span>
                            </div>
                        </div>
                    </td>
                    <td class="py-6 px-8">
                        <span class="text-lg font-black text-slate-800 leading-tight block">{{ $agenda->nama_kegiatan }}</span>
                    </td>
                    <td class="py-6 px-8">
                        <div class="flex items-center">
                            <span class="w-2 h-2 rounded-full bg-amber-400 mr-2"></span>
                            <span class="text-sm font-bold text-slate-600">{{ $agenda->penceramah ?? 'Internal Masjid' }}</span>
                        </div>
                    </td>
                    <td class="py-6 px-8">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest flex items-center italic">
                            <i class="fas fa-map-marker-alt mr-2 text-slate-300"></i> {{ $agenda->lokasi }}
                        </span>
                    </td>
                    <td class="py-6 px-8">
                        <div class="flex justify-center gap-2">
                            {{-- Letakkan di dalam kolom Aksi di tabel agenda Anda --}}
                            <a href="{{ route('admin.agenda.undangan', $agenda->id) }}" target="_blank" 
                            class="w-9 h-9 flex items-center justify-center rounded-xl bg-slate-50 text-slate-400 hover:bg-emerald-50 hover:text-emerald-600 transition shadow-sm">
                                <i class="fas fa-print text-xs"></i>
                            </a>
                             <a href="{{ route('admin.agenda.edit', $agenda->id) }}" class="w-9 h-9 flex items-center justify-center rounded-xl bg-slate-50 text-slate-400 hover:bg-blue-50 hover:text-blue-600 transition shadow-sm">
                                <i class="fas fa-edit text-xs"></i>
                             </a>
                             <form action="{{ route('admin.agenda.destroy', $agenda->id) }}" method="POST" onsubmit="return confirm('Hapus agenda ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-9 h-9 flex items-center justify-center rounded-xl bg-slate-50 text-slate-400 hover:bg-red-50 hover:text-red-600 transition shadow-sm">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                             </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-20 text-center">
                        <i class="fas fa-calendar-times text-slate-100 text-6xl mb-4"></i>
                        <p class="text-slate-400 italic text-sm">Tidak ada agenda yang ditemukan.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="p-8 bg-slate-50/50 border-t border-slate-100">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">
                Showing {{ $agendas->firstItem() }} to {{ $agendas->lastItem() }} of {{ $agendas->total() }} Results
            </p>
            {{ $agendas->appends(request()->input())->links() }}
        </div>
    </div>
</div>
@endsection