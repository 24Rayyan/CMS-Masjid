@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto">
    @if(session('success'))
    <div class="mb-6 p-4 bg-emerald-100 border border-emerald-200 text-emerald-700 rounded-2xl flex items-center shadow-sm">
        <i class="fas fa-check-circle mr-3"></i>
        <span class="font-bold">{{ session('success') }}</span>
    </div>
    @endif

    <div class="bg-white rounded-[2.5rem] p-10 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between mb-10">
            <div>
                <h2 class="text-2xl font-black text-gray-800 tracking-tight">Konfigurasi Jadwal Shalat</h2>
                <p class="text-gray-500 text-sm mt-1">Atur apakah jadwal mengikuti API otomatis atau input manual pengurus.</p>
            </div>
            <div class="h-14 w-14 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 text-2xl shadow-inner">
                <i class="fas fa-clock"></i>
            </div>
        </div>

        <form action="{{ route('admin.settings.jadwal.update') }}" method="POST" class="space-y-8">
            @csrf
            
            <div class="bg-slate-50 p-8 rounded-[2rem] border border-slate-100 relative overflow-hidden group">
                <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:scale-110 transition-transform">
                    <i class="fas fa-sync-alt text-6xl"></i>
                </div>
                <label class="block text-xs font-black text-slate-400 uppercase mb-4 tracking-[0.2em]">Mode Pengambilan Data</label>
                <select name="mode_jadwal" id="mode_jadwal" onchange="toggleManualInput()" 
                        class="w-full p-5 bg-white rounded-2xl border-2 border-slate-100 focus:border-emerald-500 focus:ring-0 font-bold text-gray-700 shadow-sm transition-all appearance-none cursor-pointer">
                    <option value="otomatis" {{ ($siteSettings['mode_jadwal'] ?? '') == 'otomatis' ? 'selected' : '' }}>Otomatis (API equran.id)</option>
                    <option value="manual" {{ ($siteSettings['mode_jadwal'] ?? '') == 'manual' ? 'selected' : '' }}>Manual (Input Mandiri)</option>
                </select>
                <p class="mt-4 text-[11px] text-slate-400 flex items-center">
                    <i class="fas fa-info-circle mr-2 text-emerald-500"></i> *Gunakan mode manual jika koneksi API sedang bermasalah atau waktu lokal berbeda.
                </p>
            </div>

            <div id="manual_inputs" class="{{ ($siteSettings['mode_jadwal'] ?? '') == 'manual' ? 'animate-fade-in' : 'hidden' }}">
                <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                    @foreach(['subuh', 'dzuhur', 'ashar', 'maghrib', 'isya'] as $waktu)
                    <div class="bg-white p-5 rounded-3xl border-2 border-slate-50 hover:border-emerald-200 transition-all shadow-sm">
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-3 tracking-widest text-center">{{ $waktu }}</label>
                        <input type="time" name="manual_{{ $waktu }}" 
                               value="{{ $siteSettings['manual_'.$waktu] ?? '' }}" 
                               class="w-full bg-transparent border-none focus:ring-0 text-xl font-black text-gray-800 p-0 text-center tracking-tighter">
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="pt-6">
                <button type="submit" class="w-full md:w-auto bg-emerald-600 hover:bg-emerald-700 text-white px-12 py-5 rounded-2xl font-black transition-all shadow-xl shadow-emerald-100 flex items-center justify-center transform hover:-translate-y-1 active:scale-95">
                    <i class="fas fa-save mr-3"></i> Simpan Konfigurasi
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    .animate-fade-in {
        animation: fadeIn 0.4s ease-out;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<script>
    function toggleManualInput() {
        const mode = document.getElementById('mode_jadwal').value;
        const manualSection = document.getElementById('manual_inputs');
        
        if (mode === 'manual') {
            manualSection.classList.remove('hidden');
            manualSection.classList.add('animate-fade-in');
        } else {
            manualSection.classList.add('hidden');
        }
    }
</script>
@endsection