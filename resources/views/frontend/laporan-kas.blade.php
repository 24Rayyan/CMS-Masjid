@extends('layouts.frontend')

@section('content')
<div class="max-w-6xl mx-auto py-12 px-4">
    <div class="text-center mb-20">
        <h1 class="text-5xl font-black text-emerald-900 tracking-tighter mb-4">Transparansi Dana & Aset</h1>
        <p class="text-slate-500 font-medium">Laporan akuntabilitas real-time {{ $siteSettings['nama_masjid'] ?? 'Masjid Al-Ikhlas' }}</p>
        <div class="flex justify-center mt-6">
            <div class="h-1.5 w-24 bg-emerald-500 rounded-full shadow-lg shadow-emerald-200"></div>
        </div>
    </div>

    <div class="mb-20 space-y-12">
        <div class="flex items-center space-x-3">
            <div class="h-8 w-1.5 bg-amber-500 rounded-full shadow-sm shadow-amber-200"></div>
            <h3 class="text-xl font-black text-slate-800 uppercase tracking-tight">Ringkasan Kas Zakat</h3>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white p-10 rounded-[3rem] border border-emerald-100 shadow-xl shadow-emerald-50/50 flex flex-col justify-center relative overflow-hidden group">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Total Pendapatan</p>
                <h4 class="text-3xl font-black text-emerald-600 tracking-tight">Rp {{ number_format($totalZakatMasuk ?? 0, 0, ',', '.') }}</h4>
                <div class="absolute -right-4 -bottom-4 h-24 w-24 bg-emerald-50 rounded-full opacity-50 group-hover:scale-110 transition-transform"></div>
            </div>

            <div class="bg-amber-500 p-10 rounded-[3rem] shadow-2xl shadow-amber-200/50 text-white relative overflow-hidden group">
                <p class="text-[10px] font-black uppercase tracking-[0.2em] mb-3 opacity-80">Sisa Kas Zakat (Net)</p>
                <h4 class="text-3xl font-black italic tracking-tight">Rp {{ number_format($sisaKasZakat ?? 0, 0, ',', '.') }}</h4>
                <i class="fas fa-hand-holding-heart absolute -right-6 -bottom-6 text-9xl opacity-10 group-hover:rotate-12 transition-transform duration-500"></i>
            </div>

            <div class="bg-white p-10 rounded-[3rem] border border-red-100 shadow-xl shadow-red-50/50 flex flex-col justify-center relative overflow-hidden group">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Total Penyaluran</p>
                <h4 class="text-3xl font-black text-red-500 tracking-tight">Rp {{ number_format($totalZakatKeluar ?? 0, 0, ',', '.') }}</h4>
                <div class="absolute -right-4 -bottom-4 h-24 w-24 bg-red-50 rounded-full opacity-50 group-hover:scale-110 transition-transform"></div>
            </div>
        </div>

        <div class="space-y-6">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-4">Rincian Perolehan Jenis Zakat</p>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach($rekapZakat as $z)
                <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm hover:shadow-md hover:border-amber-200 transition-all duration-300">
                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-2">{{ str_replace('_', ' ', $z->jenis_zakat) }}</p>
                    <h5 class="text-base font-black text-slate-800 tracking-tight">Rp {{ number_format($z->total, 0, ',', '.') }}</h5>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="mb-24 bg-white rounded-[3rem] shadow-2xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
        <div class="p-8 border-b border-slate-50 flex items-center justify-between bg-slate-50/50">
            <h2 class="text-xl font-black text-slate-800 uppercase tracking-widest"><i class="fas fa-history mr-3 text-emerald-600"></i> Riwayat Kas</h2>
            <span class="px-4 py-2 bg-emerald-100 text-emerald-700 rounded-2xl text-[10px] font-black uppercase tracking-widest">Update 2026</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-white border-b border-slate-100">
                    <tr>
                        <th class="py-6 px-8 text-[10px] font-black uppercase text-slate-400 tracking-[0.2em]">Tanggal</th>
                        <th class="py-6 px-8 text-[10px] font-black uppercase text-slate-400 tracking-[0.2em]">Keterangan</th>
                        <th class="py-6 px-8 text-[10px] font-black uppercase text-slate-400 tracking-[0.2em] text-right">Debit (Masuk)</th>
                        <th class="py-6 px-8 text-[10px] font-black uppercase text-slate-400 tracking-[0.2em] text-right">Kredit (Keluar)</th>
                        <th class="py-6 px-8 text-[10px] font-black uppercase text-slate-400 tracking-[0.2em] text-center">Nota</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($laporan as $item)
                    <tr class="hover:bg-emerald-50/30 transition-all duration-300">
                        <td class="py-6 px-8 text-sm text-slate-500 font-medium">{{ $item->tanggal }}</td>
                        <td class="py-6 px-8 font-bold text-slate-800 leading-tight">{{ $item->keterangan }}</td>
                        <td class="py-6 px-8 text-right font-black text-emerald-600 text-lg">
                            {{ $item->jenis == 'masuk' ? 'Rp '.number_format($item->nominal, 0, ',', '.') : '-' }}
                        </td>
                        <td class="py-6 px-8 text-right font-black text-red-500 text-lg">
                            {{ $item->jenis == 'keluar' ? 'Rp '.number_format($item->nominal, 0, ',', '.') : '-' }}
                        </td>
                        <td class="py-6 px-8 text-center">
                            @if($item->bukti)
                                <a href="{{ asset('storage/bukti_kas/' . $item->bukti) }}" target="_blank" 
                                   class="inline-flex items-center justify-center w-10 h-10 bg-white border border-slate-200 text-emerald-600 rounded-xl hover:bg-emerald-600 hover:text-white transition-all shadow-sm">
                                    <i class="fas fa-eye text-sm"></i>
                                </a>
                            @else
                                <span class="text-slate-300 italic text-xs">N/A</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-8 bg-slate-50/50">
            {{ $laporan->links() }}
        </div>
    </div>

    <div class="mb-20">
        <div class="flex items-center justify-between mb-10">
            <h2 class="text-3xl font-black text-slate-800 tracking-tight"><i class="fas fa-boxes-stacked mr-4 text-emerald-600"></i> Inventaris & Aset</h2>
            <div class="h-1 bg-slate-100 flex-grow mx-8 rounded-full hidden md:block"></div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse($inventaris as $item)
                @php
                    $status = $item->kondisi ?? 'Baik';
                    $color = match($status) {
                        'Perlu Diganti' => 'red',
                        'Rusak Ringan'  => 'amber',
                        default         => 'emerald',
                    };
                @endphp

                <div class="bg-white p-8 rounded-[2.5rem] shadow-xl shadow-slate-200/40 border border-slate-50 hover:border-{{ $color }}-500 hover:-translate-y-2 transition-all duration-500 group relative overflow-hidden">
                    <div class="flex items-start justify-between mb-10">
                        <div class="h-14 w-14 bg-{{ $color }}-50 rounded-2xl flex items-center justify-center text-{{ $color }}-600 text-2xl group-hover:bg-{{ $color }}-600 group-hover:text-white transition-all duration-500">
                            <i class="fas fa-toolbox"></i>
                        </div>
                        <span class="px-4 py-1.5 bg-{{ $color }}-50 text-{{ $color }}-700 rounded-xl text-[10px] font-black uppercase tracking-widest">
                            {{ $status }}
                        </span>
                    </div>

                    <div class="mb-10">
                        <h4 class="text-2xl font-black text-slate-800 group-hover:text-{{ $color }}-700 transition duration-300">
                            {{ $item->nama_barang }}
                        </h4>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-baseline">
                            <span class="text-4xl font-black text-slate-800 mr-2">{{ $item->jumlah }}</span>
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Unit</span>
                        </div>
                        <div class="h-2.5 w-12 bg-{{ $color }}-500 rounded-full shadow-sm shadow-{{ $color }}-200"></div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-20 text-center bg-slate-50 rounded-[3rem] border-2 border-dashed border-slate-200 text-slate-400 italic font-medium">
                    Belum ada data inventaris yang dipublikasikan.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection