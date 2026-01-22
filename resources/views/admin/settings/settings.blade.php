<div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100 mt-8">
    <h3 class="text-xl font-bold mb-6 text-gray-800">Konfigurasi Jadwal Shalat</h3>
    
    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="col-span-2">
                <label class="block text-sm font-bold text-gray-700 mb-2">Mode Jadwal</label>
                <select name="mode_jadwal" class="w-full p-4 bg-gray-50 rounded-2xl border-none focus:ring-2 focus:ring-emerald-500">
                    <option value="otomatis" {{ ($siteSettings['mode_jadwal'] ?? '') == 'otomatis' ? 'selected' : '' }}>Otomatis (API equran.id)</option>
                    <option value="manual" {{ ($siteSettings['mode_jadwal'] ?? '') == 'manual' ? 'selected' : '' }}>Manual (Input Sendiri)</option>
                </select>
            </div>

            @foreach(['subuh', 'dzuhur', 'ashar', 'maghrib', 'isya'] as $waktu)
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2 uppercase">{{ $waktu }}</label>
                <input type="time" name="manual_{{ $waktu }}" value="{{ $siteSettings['manual_'.$waktu] ?? '' }}" 
                       class="w-full p-4 bg-gray-50 rounded-2xl border-none focus:ring-2 focus:ring-emerald-500">
            </div>
            @endforeach
        </div>
        
        <button type="submit" class="mt-8 bg-emerald-600 text-white px-8 py-4 rounded-2xl font-bold hover:bg-emerald-700 transition shadow-lg">
            Simpan Konfigurasi Jadwal
        </button>
    </form>
</div>