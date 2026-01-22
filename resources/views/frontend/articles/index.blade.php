@extends('layouts.frontend')

@section('content')
<div class="max-w-6xl mx-auto py-12 px-4">
    <div class="mb-12">
        <h2 class="text-4xl font-black text-gray-800 tracking-tighter">Seluruh Artikel & Kabar Dakwah</h2>
        <div class="h-1.5 w-20 bg-emerald-500 rounded-full mt-2"></div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @foreach($articles as $article)
        <div class="bg-white rounded-[2.5rem] overflow-hidden shadow-sm border border-gray-100 group hover:shadow-xl transition-all flex flex-col h-full">
            {{-- KONTAINER GAMBAR/PLACEHOLDER (Tinggi tetap 52 agar sejajar) --}}
            <div class="h-52 overflow-hidden relative">
                @if($article->image)
                    {{-- Tampilan Jika Ada Gambar --}}
                    <img src="{{ asset('storage/' . $article->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                @else
                    {{-- Tampilan Placeholder Estetik untuk Laporan Otomatis --}}
                    @php
                        // Deteksi kategori berdasarkan konten atau judul untuk menentukan warna
                        $isLaporan = Str::contains(strtolower($article->category), 'laporan') || Str::contains(strtolower($article->title), 'transparansi');
                        $gradient = $isLaporan ? 'from-emerald-500 to-teal-700' : 'from-blue-500 to-indigo-700';
                        $icon = $isLaporan ? 'fas fa-chart-bar' : 'fas fa-newspaper';
                    @endphp
                    <div class="w-full h-full bg-gradient-to-br {{ $gradient }} flex flex-col items-center justify-center text-white relative overflow-hidden">
                        {{-- Watermark Background --}}
                        <i class="fas fa-mosque absolute -right-4 -bottom-4 text-8xl opacity-10 group-hover:scale-125 transition-transform duration-700"></i>
                        
                        {{-- Icon Utama --}}
                        <div class="relative z-10 flex flex-col items-center">
                            <i class="{{ $icon }} text-4xl mb-2 opacity-80 group-hover:rotate-12 transition-transform"></i>
                            <span class="text-[10px] font-black uppercase tracking-[0.2em] opacity-60">
                                {{ $article->category ?? 'Official News' }}
                            </span>
                        </div>
                    </div>
                @endif
            </div>

            <div class="p-8 flex-1 flex flex-col">
                {{-- Metadata Tanggal (Pastikan config/app.php sudah Asia/Jakarta) --}}
                <div class="flex items-center gap-2 mb-3">
                    <span class="text-[10px] font-black text-emerald-600 uppercase tracking-widest">
                        <i class="far fa-calendar-alt mr-1"></i> {{ $article->created_at->translatedFormat('d M Y') }}
                    </span>
                </div>

                <h3 class="text-xl font-bold mb-3 line-clamp-2 h-14 group-hover:text-emerald-700 transition leading-snug">
                    {{ $article->title }}
                </h3>
                
                <p class="text-gray-500 text-sm line-clamp-3 mb-6 flex-1">
                    {{ Str::limit(strip_tags($article->content), 100) }}
                </p>

                <a href="{{ route('frontend.articles.show', $article->id) }}" class="text-emerald-700 font-bold text-sm inline-flex items-center group/link">
                    Baca Selengkapnya 
                    <span class="ml-2 group-hover/link:translate-x-1 transition-transform">→</span>
                </a>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-12">
        {{ $articles->links() }}
    </div>
</div>
@endsection