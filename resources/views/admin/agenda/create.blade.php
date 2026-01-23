@extends('layouts.admin')

@section('content')
<div class="max-w-5xl mx-auto py-10 px-6" x-data="{ nama: '', lokasi: '', tanggal: '' }">
    {{-- Top Navigation & Title --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-12 gap-6">
        <div class="space-y-1">
            <h2 class="text-4xl font-black text-slate-900 tracking-tighter">Agenda Baru</h2>
            <p class="text-slate-500 font-medium">Daulat jadwal kegiatan ibadah dan sosial untuk jamaah masjid.</p>
        </div>
        <a href="{{ route('admin.agenda.index') }}" class="inline-flex items-center px-6 py-3 bg-white border border-slate-200 rounded-2xl text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-emerald-600 hover:border-emerald-100 hover:shadow-lg transition-all group">
            <i class="fas fa-arrow-left mr-3 transform group-hover:-translate-x-1 transition-transform"></i> Kembali ke Panel
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        {{-- Left Column: Form Utama --}}
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-white rounded-[3rem] p-10 md:p-14 shadow-2xl shadow-slate-200/40 border border-slate-50 relative overflow-hidden">
                <form action="{{ route('admin.agenda.store') }}" method="POST">
                    @csrf
                    
                    <div class="space-y-10">
                        {{-- Field: Nama Kegiatan --}}
                        <div class="relative group">
                            <label class="absolute -top-3 left-8 px-3 bg-white text-[10px] font-black text-slate-400 uppercase tracking-widest group-focus-within:text-emerald-500 transition-colors">Nama Kegiatan</label>
                            <input type="text" name="nama_kegiatan" x-model="nama" placeholder="Contoh: Kajian Rutin Maghrib"
                                   class="w-full px-8 py-6 bg-slate-50 rounded-[2rem] border-2 border-transparent focus:border-emerald-500 focus:bg-white focus:ring-0 font-bold text-slate-700 transition-all" required>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            {{-- Field: Waktu --}}
                            <div class="relative group">
                                <label class="absolute -top-3 left-8 px-3 bg-white text-[10px] font-black text-slate-400 uppercase tracking-widest group-focus-within:text-emerald-500 transition-colors">Waktu & Tanggal</label>
                                <input type="datetime-local" name="waktu_mulai" x-model="tanggal"
                                       class="w-full px-8 py-6 bg-slate-50 rounded-[2rem] border-2 border-transparent focus:border-emerald-500 focus:bg-white focus:ring-0 font-bold text-slate-700 transition-all" required>
                            </div>

                            {{-- Field: Penceramah --}}
                            <div class="relative group">
                                <label class="absolute -top-3 left-8 px-3 bg-white text-[10px] font-black text-slate-400 uppercase tracking-widest group-focus-within:text-emerald-500 transition-colors">Penceramah (Opsional)</label>
                                <input type="text" name="penceramah" placeholder="Ust. Fulan"
                                       class="w-full px-8 py-6 bg-slate-50 rounded-[2rem] border-2 border-transparent focus:border-emerald-500 focus:bg-white focus:ring-0 font-bold text-slate-700 transition-all">
                            </div>
                        </div>

                        {{-- Field: Lokasi --}}
                        <div class="relative group">
                            <label class="absolute -top-3 left-8 px-3 bg-white text-[10px] font-black text-slate-400 uppercase tracking-widest group-focus-within:text-emerald-500 transition-colors">Lokasi</label>
                            <div class="flex items-center bg-slate-50 rounded-[2rem] border-2 border-transparent focus-within:border-emerald-500 focus-within:bg-white transition-all overflow-hidden">
                                <span class="pl-8 text-slate-300"><i class="fas fa-map-marker-alt"></i></span>
                                <input type="text" name="lokasi" x-model="lokasi" placeholder="Ruang Utama Masjid"
                                       class="w-full px-4 py-6 bg-transparent border-none focus:ring-0 font-bold text-slate-700" required>
                            </div>
                        </div>

                        {{-- Action Button --}}
                        <div class="pt-6">
                            <button type="submit" class="w-full bg-slate-900 hover:bg-emerald-600 text-white py-6 rounded-[2rem] font-black uppercase tracking-[0.2em] shadow-xl shadow-slate-900/20 hover:shadow-emerald-500/40 transition-all transform active:scale-95">
                                Simpan Agenda Baru
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Right Column: Live Preview Card --}}
        <div class="space-y-8">
            <div class="bg-emerald-600 rounded-[3rem] p-8 text-white shadow-xl shadow-emerald-100 relative overflow-hidden group">
                <p class="text-[9px] font-black uppercase tracking-widest opacity-60 mb-6 italic">Live Preview</p>
                <div class="relative z-10 min-h-[120px]">
                    <h4 class="text-2xl font-black mb-2 leading-tight" x-text="nama || 'Nama Kegiatan'"></h4>
                    <p class="text-xs font-bold opacity-80 mb-6">
                        <i class="far fa-calendar-alt mr-2"></i> <span x-text="tanggal ? new Date(tanggal).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) : 'Pilih Tanggal'"></span>
                    </p>
                    
                    <div class="p-4 bg-white/10 backdrop-blur-md rounded-2xl border border-white/10">
                        <p class="text-[8px] font-black uppercase mb-1">Lokasi Rencana</p>
                        <p class="text-sm font-bold" x-text="lokasi || 'Tentukan Lokasi'"></p>
                    </div>
                </div>
                <i class="fas fa-calendar-plus absolute -right-6 -bottom-6 text-9xl opacity-10 group-hover:rotate-12 transition-transform duration-500"></i>
            </div>

            {{-- Info Box --}}
            <div class="bg-slate-50 p-8 rounded-[2.5rem] border border-slate-100">
                <h5 class="text-xs font-black text-slate-800 uppercase tracking-widest mb-4 flex items-center">
                    <i class="fas fa-lightbulb mr-2 text-amber-500"></i> Tips Input
                </h5>
                <p class="text-[10px] font-medium text-slate-500 leading-relaxed mb-4">Agenda yang diinput akan otomatis muncul pada widget **Agenda Mendatang** di Dashboard Utama.</p>
                <div class="h-px bg-slate-200 w-full mb-4"></div>
                <p class="text-[10px] font-medium text-slate-500 leading-relaxed italic">"Sampaikanlah dariku walau hanya satu ayat."</p>
            </div>
        </div>
    </div>
</div>

{{-- AlpineJS untuk Live Preview --}}
<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
@endsection