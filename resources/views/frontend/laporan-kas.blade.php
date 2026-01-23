@extends('layouts.frontend')

@section('content')
{{-- Logic: Sinkronisasi tab dengan URL hash agar posisi tab tidak reset saat pagination diklik --}}
<div class="max-w-6xl mx-auto py-12 px-4" 
     x-data="{ 
        tab: window.location.hash ? window.location.hash.substring(1) : 'zakat',
        updateHash(newTab) {
            this.tab = newTab;
            window.location.hash = newTab;
        }
     }">
    
    {{-- Header --}}
    <div class="text-center mb-12">
        <h1 class="text-4xl md:text-5xl font-black text-emerald-900 tracking-tighter mb-4">Transparansi Masjid</h1>
        <p class="text-slate-500 font-medium">Laporan akuntabilitas real-time {{ $siteSettings['nama_masjid'] ?? 'Masjid Al-Ikhlas' }}</p>
        <div class="flex justify-center mt-6">
            <div class="h-1.5 w-20 bg-emerald-500 rounded-full shadow-lg shadow-emerald-200"></div>
        </div>
    </div>

    {{-- Navigasi Tab Efektif --}}
    <div class="flex flex-wrap justify-center gap-2 mb-10 bg-slate-100 p-1.5 rounded-[2rem] max-w-2xl mx-auto">
        <button @click="updateHash('zakat')" :class="tab === 'zakat' ? 'bg-white text-emerald-700 shadow-sm' : 'text-slate-500 hover:text-slate-700'" class="flex-1 py-3 px-6 rounded-full text-[10px] font-black uppercase tracking-widest transition-all">
            <i class="fas fa-hand-holding-heart mr-2"></i> Kas Zakat
        </button>
        <button @click="updateHash('riwayat')" :class="tab === 'riwayat' ? 'bg-white text-emerald-700 shadow-sm' : 'text-slate-500 hover:text-slate-700'" class="flex-1 py-3 px-6 rounded-full text-[10px] font-black uppercase tracking-widest transition-all">
            <i class="fas fa-history mr-2"></i> Riwayat Kas
        </button>
        <button @click="updateHash('aset')" :class="tab === 'aset' ? 'bg-white text-emerald-700 shadow-sm' : 'text-slate-500 hover:text-slate-700'" class="flex-1 py-3 px-6 rounded-full text-[10px] font-black uppercase tracking-widest transition-all">
            <i class="fas fa-boxes-stacked mr-2"></i> Daftar Aset
        </button>
    </div>

    {{-- Content Area --}}
    <div class="min-h-[500px]">
        {{-- Tab Zakat --}}
        <div x-show="tab === 'zakat'" x-transition class="space-y-10">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-8 rounded-[2.5rem] border border-emerald-100 shadow-sm relative overflow-hidden group">
                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-2">Total Pendapatan</p>
                    <h4 class="text-2xl font-black text-emerald-600 tracking-tight">Rp {{ number_format($totalZakatMasuk ?? 0, 0, ',', '.') }}</h4>
                    <div class="absolute -right-4 -bottom-4 h-16 w-16 bg-emerald-50 rounded-full opacity-50"></div>
                </div>

                <div class="bg-amber-500 p-8 rounded-[2.5rem] shadow-lg shadow-amber-200/50 text-white relative overflow-hidden group">
                    <p class="text-[9px] font-black uppercase tracking-widest mb-2 opacity-80">Sisa Netto</p>
                    <h4 class="text-2xl font-black tracking-tight">Rp {{ number_format($sisaKasZakat ?? 0, 0, ',', '.') }}</h4>
                    <i class="fas fa-wallet absolute -right-4 -bottom-4 text-6xl opacity-10"></i>
                </div>

                <div class="bg-white p-8 rounded-[2.5rem] border border-red-100 shadow-sm relative overflow-hidden group">
                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-2">Penyaluran</p>
                    <h4 class="text-2xl font-black text-red-500 tracking-tight">Rp {{ number_format($totalZakatKeluar ?? 0, 0, ',', '.') }}</h4>
                    <div class="absolute -right-4 -bottom-4 h-16 w-16 bg-red-50 rounded-full opacity-50"></div>
                </div>
            </div>

            <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-6 flex items-center">
                    <span class="w-8 h-px bg-slate-200 mr-3"></span> Rincian per Jenis Zakat
                </p>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach($rekapZakat as $z)
                    <div class="bg-slate-50 p-5 rounded-2xl border border-transparent hover:border-amber-200 transition-all">
                        <p class="text-[8px] font-black text-slate-400 uppercase mb-1">{{ str_replace('_', ' ', $z->jenis_zakat) }}</p>
                        <h5 class="text-sm font-black text-slate-800 tracking-tight">Rp {{ number_format($z->total, 0, ',', '.') }}</h5>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Tab Riwayat Kas --}}
        <div x-show="tab === 'riwayat'" x-transition>
            <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
                <div class="p-6 bg-slate-50/50 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="text-xs font-black text-slate-800 uppercase tracking-widest">Arus Kas Masjid</h2>
                    <span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-full text-[8px] font-black uppercase">Live 2026</span>
                </div>
                <div class="overflow-x-auto max-h-[600px] overflow-y-auto">
                    <table class="w-full text-left">
                        <thead class="sticky top-0 bg-white z-10 border-b border-slate-100">
                            <tr>
                                <th class="py-4 px-6 text-[9px] font-black uppercase text-slate-400">Tanggal</th>
                                <th class="py-4 px-6 text-[9px] font-black uppercase text-slate-400">Keterangan</th>
                                <th class="py-4 px-6 text-[9px] font-black uppercase text-slate-400 text-right">Debit</th>
                                <th class="py-4 px-6 text-[9px] font-black uppercase text-slate-400 text-right">Kredit</th>
                                <th class="py-4 px-6 text-[9px] font-black uppercase text-slate-400 text-center">Nota</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($laporan as $item)
                            <tr class="hover:bg-emerald-50/30 transition-all">
                                <td class="py-4 px-6 text-xs text-slate-500">{{ $item->tanggal }}</td>
                                <td class="py-4 px-6 text-xs font-bold text-slate-800">{{ $item->keterangan }}</td>
                                <td class="py-4 px-6 text-right font-black text-emerald-600 text-sm">
                                    {{ $item->jenis == 'masuk' ? 'Rp '.number_format($item->nominal, 0, ',', '.') : '-' }}
                                </td>
                                <td class="py-4 px-6 text-right font-black text-red-500 text-sm">
                                    {{ $item->jenis == 'keluar' ? 'Rp '.number_format($item->nominal, 0, ',', '.') : '-' }}
                                </td>
                                <td class="py-4 px-6 text-center">
                                    {{-- Nota Logic: Hanya muncul jika ada bukti --}}
                                    @if($item->bukti)
                                        <a href="{{ asset('storage/bukti_kas/' . $item->bukti) }}" 
                                           target="_blank" 
                                           class="inline-flex items-center justify-center w-8 h-8 bg-emerald-50 text-emerald-600 rounded-lg hover:bg-emerald-600 hover:text-white transition-all shadow-sm">
                                            <i class="fas fa-file-invoice text-xs"></i>
                                        </a>
                                    @else
                                        <span class="text-slate-200">-</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-6 bg-slate-50/50 border-t border-slate-100">
                    {{-- Pagination links --}}
                    {{ $laporan->links() }}
                </div>
            </div>
        </div>

        {{-- Tab Aset --}}
        <div x-show="tab === 'aset'" x-transition>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                @forelse($inventaris as $item)
                    @php
                        $status = $item->kondisi ?? 'Baik';
                        $color = match($status) { 'Perlu Diganti' => 'red', 'Rusak Ringan' => 'amber', default => 'emerald' };
                    @endphp
                    <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm hover:border-{{ $color }}-400 transition-all">
                        <div class="flex justify-between items-start mb-4">
                            <div class="h-10 w-10 bg-{{ $color }}-50 rounded-xl flex items-center justify-center text-{{ $color }}-600">
                                <i class="fas fa-toolbox text-sm"></i>
                            </div>
                            <span class="px-2 py-1 bg-{{ $color }}-50 text-{{ $color }}-700 rounded-md text-[7px] font-black uppercase tracking-tighter">
                                {{ $status }}
                            </span>
                        </div>
                        <h4 class="text-sm font-black text-slate-800 mb-2 truncate" title="{{ $item->nama_barang }}">{{ $item->nama_barang }}</h4>
                        <div class="flex items-center text-slate-400 text-[10px] font-bold">
                            <span class="text-lg font-black text-slate-800 mr-1">{{ $item->jumlah }}</span> Unit
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-20 text-center bg-slate-50 rounded-[2.5rem] border-2 border-dashed border-slate-200 text-slate-400 italic">
                        Belum ada data inventaris yang dipublikasikan.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Script for handling pagination hash --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Target all links within the pagination area
        const paginationLinks = document.querySelectorAll('.pagination a, [role=\'navigation\'] a');
        
        paginationLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                // Force URL to include #riwayat hash so AlpineJS stays on the correct tab
                const url = new URL(this.href);
                url.hash = 'riwayat';
                this.href = url.href;
            });
        });
    });
</script>

<script src="//unpkg.com/alpinejs" defer></script>
@endsection