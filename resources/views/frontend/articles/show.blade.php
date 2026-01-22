@extends('layouts.frontend')

@section('content')
<div class="max-w-4xl mx-auto py-12 px-4">
    <a href="/" class="inline-flex items-center text-emerald-600 font-bold mb-8 hover:translate-x-1 transition-transform">
        <i class="fas fa-arrow-left mr-2"></i> Kembali ke Beranda
    </a>

    <div class="mb-10 text-center">
        <span class="bg-emerald-100 text-emerald-700 px-4 py-1 rounded-full text-xs font-bold uppercase tracking-widest">
            {{ $article->category ?? 'Kabar & Artikel Dakwah' }}
        </span>
        <h1 class="text-4xl md:text-5xl font-black text-gray-900 mt-6 leading-tight">
            {{ $article->title }}
        </h1>
        <div class="flex items-center justify-center mt-6 text-gray-500 text-sm">
            <span class="flex items-center">
                <i class="far fa-calendar-alt mr-2 text-emerald-500"></i> 
                {{-- Tanggal otomatis menyesuaikan zona waktu lokal --}}
                {{ $article->created_at->translatedFormat('d F Y') }}
            </span>
            <span class="mx-4">|</span>
            <span class="flex items-center"><i class="far fa-user mr-2 text-emerald-500"></i> Admin Masjid</span>
        </div>
    </div>

    {{-- AREA GAMBAR UTAMA: Hanya tampil jika ada file gambar --}}
    @if($article->image)
    <div class="rounded-[3rem] overflow-hidden shadow-2xl mb-12 border-8 border-white">
        <img src="{{ asset('storage/' . $article->image) }}" class="w-full object-cover max-h-[500px]" alt="{{ $article->title }}">
    </div>
    @else
    {{-- Pengganti area kosong agar judul dan konten tetap proporsional --}}
    <div class="mb-12 border-b border-gray-100 pb-12"></div>
    @endif

    {{-- KONTEN ARTIKEL: Menggunakan {!! !!} agar tabel laporan dari controller tampil sempurna --}}
    <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed space-y-6">
        {!! $article->content !!}
    </div>

    <div class="mt-16 pt-10 border-t border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="flex items-center gap-4">
            <span class="text-sm font-bold text-gray-400 uppercase tracking-widest">Bagikan:</span>
            <a href="#" class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center hover:scale-110 transition"><i class="fab fa-facebook-f"></i></a>
            <a href="#" class="w-10 h-10 rounded-full bg-green-500 text-white flex items-center justify-center hover:scale-110 transition"><i class="fab fa-whatsapp"></i></a>
        </div>
    </div>
</div>

{{-- SECTION ARTIKEL TERKAIT --}}
<div class="bg-gray-50 py-20 mt-20">
    <div class="max-w-6xl mx-auto px-4">
        <h3 class="text-2xl font-black text-gray-800 mb-10 tracking-tight">Artikel Terkait Lainnya</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($otherArticles as $item)
            <a href="{{ route('frontend.articles.show', $item->id) }}" class="group">
                <div class="bg-white rounded-[2.5rem] overflow-hidden shadow-sm hover:shadow-xl transition-all p-2 border border-gray-100 h-full flex flex-col">
                    {{-- KONTAINER THUMBNAIL: Tetap 48 agar grid sejajar meskipun menggunakan placeholder --}}
                    <div class="h-48 rounded-[2rem] overflow-hidden mb-4 relative">
                        @if($item->image)
                            <img src="{{ asset('storage/' . $item->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        @else
                            {{-- Placeholder estetik untuk artikel terkait tanpa gambar --}}
                            @php
                                $isLaporanRelated = Str::contains(strtolower($item->category), 'laporan') || Str::contains(strtolower($item->title), 'transparansi');
                                $gradRelated = $isLaporanRelated ? 'from-emerald-400 to-teal-600' : 'from-blue-400 to-indigo-600';
                            @endphp
                            <div class="w-full h-full bg-gradient-to-br {{ $gradRelated }} flex items-center justify-center text-white relative overflow-hidden">
                                <i class="fas fa-mosque absolute -right-2 -bottom-2 text-6xl opacity-10 group-hover:scale-110 transition-transform"></i>
                                <i class="{{ $isLaporanRelated ? 'fas fa-chart-line' : 'fas fa-newspaper' }} text-3xl opacity-50"></i>
                            </div>
                        @endif
                    </div>
                    <div class="px-4 pb-6 flex-1">
                        <h4 class="font-bold text-gray-800 line-clamp-2 group-hover:text-emerald-700 transition leading-snug">
                            {{ $item->title }}
                        </h4>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</div>
@endsection