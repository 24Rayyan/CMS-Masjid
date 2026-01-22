@extends('layouts.frontend')

@section('content')
<div class="relative bg-emerald-700 rounded-[3rem] overflow-hidden mb-16 shadow-2xl">
    <div class="absolute inset-0 bg-black/20"></div>
    <div class="relative px-8 py-20 text-center text-white">
        <h1 class="text-4xl md:text-6xl font-black mb-4">{{ $siteSettings['nama_masjid'] ?? 'Masjid Al-Ikhlas' }}</h1>
        <p class="text-emerald-100 text-lg md:text-xl max-w-2xl mx-auto font-medium">
            "{{ $siteSettings['kalimat_sambutan'] ?? 'Membangun Umat Berdasarkan Al-Qur\'an dan Sunnah' }}"
        </p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-16">
    <div class="lg:col-span-2 bg-white rounded-[2.5rem] p-8 shadow-sm border border-gray-100">
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
            <div>
                <h3 class="text-2xl font-bold text-gray-800 flex items-center">
                    <span class="mr-3 text-emerald-600">🕒</span> Jadwal Shalat Hari Ini
                </h3>
                <div class="flex items-center mt-2 text-sm font-bold space-x-3">
                    <span id="realtime-clock" class="text-emerald-600 bg-emerald-50 px-3 py-1 rounded-lg">00:00:00</span>
                    <span id="countdown-text" class="text-slate-400 italic font-medium">Menghitung waktu shalat...</span>
                </div>
            </div>
            <span class="inline-block text-sm font-bold text-emerald-600 bg-emerald-50 px-4 py-1 rounded-full uppercase tracking-widest self-start md:self-center">
                {{ $lokasi }}
            </span>
        </div>
        
        <div class="grid grid-cols-3 md:grid-cols-5 gap-4">
            @if($jadwal)
                @php
                    $listWaktu = [
                        'Subuh' => $jadwal['subuh'],
                        'Dzuhur' => $jadwal['dzuhur'],
                        'Ashar' => $jadwal['ashar'],
                        'Maghrib' => $jadwal['maghrib'],
                        'Isya' => $jadwal['isya']
                    ];
                @endphp

                @foreach($listWaktu as $label => $jam)
                <div class="prayer-card text-center p-4 rounded-3xl bg-gray-50 border-2 border-transparent transition-all duration-500 group shadow-sm" id="card-{{ strtolower($label) }}">
                    <p class="text-xs font-bold text-gray-400 uppercase mb-2 group-hover:text-emerald-600">{{ $label }}</p>
                    <p class="text-xl font-black text-gray-800 prayer-time" data-waktu="{{ strtolower($label) }}">{{ $jam }}</p>
                </div>
                @endforeach
            @else
                <div class="col-span-5 text-center py-4 text-gray-400 italic">
                    Jadwal shalat sedang diperbarui...
                </div>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-gray-100 flex flex-col justify-between relative overflow-hidden group">
        <div class="relative z-10">
            <h3 class="text-xl font-bold text-gray-800 mb-2">Transparansi Kas</h3>
            <p class="text-gray-400 text-xs mb-4 uppercase font-bold tracking-widest">Total Saldo Saat Ini</p>
            <div class="text-3xl font-black text-emerald-700">
                Rp {{ number_format($totalSaldo, 0, ',', '.') }}
            </div>
        </div>
        <a href="{{ route('frontend.laporan') }}" class="relative z-10 mt-6 block w-full text-center bg-gray-900 text-white py-4 rounded-2xl font-bold hover:bg-black transition shadow-lg">
            Detail Laporan →
        </a>
    </div>
</div>

<div class="mb-16">
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-3xl font-black text-gray-800">Artikel & Kabar Dakwah</h2>
        <a href="{{ route('frontend.articles.index') }}" class="text-emerald-700 font-bold hover:underline flex items-center">
            Lihat Semua <i class="fas fa-chevron-right ml-2 text-xs"></i>
        </a>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @forelse($articles as $article)
        <div class="bg-white rounded-[2.5rem] overflow-hidden shadow-sm border border-gray-100 group hover:shadow-xl transition-all duration-500 flex flex-col h-full">
            {{-- PERBAIKAN: Kontainer Gambar/Placeholder dengan Tinggi Tetap 56 --}}
            <div class="h-56 overflow-hidden relative">
                @if($article->image)
                    {{-- Tampilan Jika Ada Gambar --}}
                    <img src="{{ asset('storage/' . $article->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                @else
                    {{-- PLACEHOLDER ESTETIK: Menghilangkan kesan kosong seperti di image_8e732a.png --}}
                    @php
                        // Deteksi otomatis tipe artikel berdasarkan judul atau kategori
                        $isLaporan = Str::contains(strtolower($article->title), ['laporan', 'transparansi', 'zakat']);
                        $gradient = $isLaporan ? 'from-emerald-500 to-teal-700' : 'from-blue-500 to-indigo-700';
                        $icon = $isLaporan ? 'fas fa-chart-bar' : 'fas fa-newspaper';
                    @endphp
                    <div class="w-full h-full bg-gradient-to-br {{ $gradient }} flex flex-col items-center justify-center text-white p-6 relative overflow-hidden">
                        {{-- Ornamen Masjid Transparan di Latar Belakang --}}
                        <i class="fas fa-mosque absolute -right-6 -bottom-6 text-9xl opacity-10 group-hover:scale-125 transition-transform duration-700"></i>
                        
                        {{-- Icon Pusat & Label --}}
                        <div class="relative z-10 flex flex-col items-center">
                            <i class="{{ $icon }} text-5xl mb-3 opacity-80 group-hover:rotate-12 transition-transform"></i>
                            <span class="text-[10px] font-black uppercase tracking-[0.3em] opacity-60">Official Report</span>
                        </div>
                    </div>
                @endif

                {{-- Badge Tanggal Tetap Mengambang di Atas Gambar/Placeholder --}}
                <div class="absolute top-4 left-4 bg-white/90 backdrop-blur px-3 py-1 rounded-full text-[10px] font-bold text-gray-600 uppercase shadow-sm">
                    {{ $article->created_at->translatedFormat('d M Y') }}
                </div>
            </div>

            <div class="p-8 flex-1 flex flex-col">
                <h3 class="text-xl font-bold text-gray-800 mb-3 line-clamp-2 h-14 group-hover:text-emerald-700 transition leading-snug">
                    {{ $article->title }}
                </h3>
                <p class="text-gray-500 text-sm line-clamp-3 mb-6 leading-relaxed flex-1">
                    {{ Str::limit(strip_tags($article->content), 100) }}
                </p>
                <a href="{{ route('frontend.articles.show', $article->id) }}" class="inline-flex items-center text-emerald-700 font-bold text-sm hover:translate-x-1 transition-transform">
                    Baca Selengkapnya <i class="fas fa-arrow-right ml-2 text-xs"></i>
                </a>
            </div>
        </div>
        @empty
        <p class="col-span-full text-center text-gray-400 italic py-10">Belum ada artikel yang diterbitkan.</p>
        @endforelse
    </div>
</div>

<div class="bg-emerald-50 rounded-[3rem] p-12">
    <div class="max-w-4xl mx-auto">
        <h2 class="text-3xl font-black text-center text-gray-800 mb-10">Agenda Masjid Mendatang</h2>
        <div class="space-y-4">
            @forelse($agendas as $agenda)
            <div class="bg-white p-6 rounded-3xl flex items-center shadow-sm hover:shadow-md transition">
                <div class="bg-emerald-100 text-emerald-700 w-16 h-16 rounded-2xl flex flex-col items-center justify-center mr-6 shadow-sm">
                    <span class="text-xs font-bold uppercase">{{ $agenda->waktu_mulai->translatedFormat('M') }}</span>
                    <span class="text-2xl font-black">{{ $agenda->waktu_mulai->format('d') }}</span>
                </div>
                <div class="flex-grow">
                    <h4 class="font-bold text-gray-800 text-lg">{{ $agenda->nama_kegiatan }}</h4>
                    <p class="text-gray-500 text-sm flex items-center mt-1">
                        <i class="far fa-clock mr-2 text-emerald-500"></i> {{ $agenda->waktu_mulai->format('H:i') }} WIB 
                        <span class="mx-3 text-gray-300">|</span> 
                        <i class="fas fa-user-tie mr-2 text-emerald-500"></i> {{ $agenda->penceramah ?? 'Umum' }}
                    </p>
                </div>
                <div class="hidden md:block text-right">
                    <span class="bg-emerald-50 text-emerald-700 px-4 py-2 rounded-xl text-xs font-bold">{{ $agenda->lokasi }}</span>
                </div>
            </div>
            @empty
            <p class="text-center text-gray-400 italic">Tidak ada agenda dalam waktu dekat.</p>
            @endforelse
        </div>
    </div>
</div>

<script>
    function updateShalatRealtime() {
        const now = new Date();
        const clockEl = document.getElementById('realtime-clock');
        const countdownEl = document.getElementById('countdown-text');
        
        // 1. Tampilkan Jam Sekarang
        clockEl.innerText = now.toLocaleTimeString('id-ID', { hour12: false });

        // 2. Logika Hitung Mundur Shalat
        const times = document.querySelectorAll('.prayer-time');
        let nextPrayer = null;
        let minDiff = Infinity;

        const currentMinutes = now.getHours() * 60 + now.getMinutes();

        times.forEach(el => {
            const label = el.getAttribute('data-waktu');
            const [h, m] = el.innerText.split(':').map(Number);
            const prayerMinutes = h * 60 + m;
            
            // Reset highlight
            const card = document.getElementById(`card-${label}`);
            card.classList.remove('border-emerald-500', 'bg-emerald-50/50', 'scale-105');
            card.classList.add('bg-gray-50');

            let diff = prayerMinutes - currentMinutes;

            if (diff > 0 && diff < minDiff) {
                minDiff = diff;
                nextPrayer = { name: label, hours: h, minutes: m };
            }
        });

        if (nextPrayer) {
            // Highlight card terdekat
            const activeCard = document.getElementById(`card-${nextPrayer.name}`);
            activeCard.classList.remove('bg-gray-50');
            activeCard.classList.add('border-emerald-500', 'bg-emerald-50/50', 'scale-105');

            // Hitung jam & menit sisa
            const hSisa = Math.floor(minDiff / 60);
            const mSisa = minDiff % 60;
            let textSisa = `Menuju ${nextPrayer.name.charAt(0).toUpperCase() + nextPrayer.name.slice(1)}: `;
            if(hSisa > 0) textSisa += `${hSisa} jam `;
            textSisa += `${mSisa} menit lagi`;
            
            countdownEl.innerText = textSisa;
            countdownEl.classList.add('text-emerald-600');
            countdownEl.classList.remove('text-slate-400');
        } else {
            countdownEl.innerText = "Waktu shalat hari ini telah selesai";
        }
    }

    setInterval(updateShalatRealtime, 1000);
    window.onload = updateShalatRealtime;
</script>
@endsection