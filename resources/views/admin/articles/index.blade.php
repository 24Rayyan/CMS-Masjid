@extends('layouts.admin')

@section('content')
<div class="max-w-6xl mx-auto py-8 px-4">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
        <div>
            <h2 class="text-3xl font-bold text-gray-800 tracking-tight">Manajemen Artikel</h2>
            <p class="text-gray-500 mt-1">Publikasikan dakwah dan berita kegiatan masjid untuk jamaah.</p>
        </div>
        <a href="{{ route('admin.articles.create') }}" class="inline-flex items-center bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 px-6 rounded-2xl shadow-lg shadow-emerald-100 transition-all transform hover:-translate-y-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tulis Artikel Baru
        </a>
    </div>

    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-2xl mb-8 flex items-center shadow-sm">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span class="font-medium">{{ session('success') }}</span>
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($articles as $article)
        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden flex flex-col group transition-all hover:shadow-xl hover:border-emerald-100">
            <div class="h-52 overflow-hidden bg-gray-50 relative">
                @if($article->image)
                    <img src="{{ asset('storage/' . $article->image) }}" class="w-full h-full object-cover transition duration-500 group-hover:scale-110" alt="{{ $article->title }}">
                @else
                    <div class="flex items-center justify-center h-full text-gray-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                @endif
                <div class="absolute bottom-4 left-4">
                    <span class="bg-emerald-600 text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider shadow-lg">
                        {{ $article->created_at->translatedFormat('d M Y') }}
                    </span>
                </div>
            </div>

            <div class="p-7 flex-grow flex flex-col">
                <h3 class="text-xl font-bold text-gray-800 leading-snug mb-3 group-hover:text-emerald-700 transition line-clamp-2 h-14">
                    {{ $article->title }}
                </h3>
                <p class="text-gray-500 text-sm line-clamp-3 mb-8 leading-relaxed">
                    {{ Str::limit(strip_tags($article->content), 120) }}
                </p>
                
                <div class="mt-auto pt-5 border-t border-gray-50 flex items-center justify-between">
                    <div class="flex items-center gap-1">
                        <a href="{{ route('admin.articles.edit', $article->id) }}" class="p-2.5 text-gray-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-xl transition shadow-sm border border-transparent hover:border-emerald-100">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </a>
                        <form action="{{ route('admin.articles.destroy', $article->id) }}" method="POST" onsubmit="return confirm('Hapus artikel ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-2.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-xl transition shadow-sm border border-transparent hover:border-red-100">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </form>
                    </div>
                    <span class="text-xs font-bold text-gray-400 italic">Oleh: Admin</span>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full py-24 bg-white rounded-[3rem] border-2 border-dashed border-gray-100 text-center shadow-inner">
            <div class="bg-gray-50 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10l4 4v10a2 2 0 01-2 2z" />
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-800 mb-2">Belum Ada Artikel</h3>
            <p class="text-gray-400 mb-8 max-w-sm mx-auto">Mari bagikan ilmu dakwah atau berita seputar Masjid Al-Ikhlas kepada jamaah.</p>
            <a href="{{ route('admin.articles.create') }}" class="bg-emerald-600 text-white px-10 py-4 rounded-2xl font-bold hover:bg-emerald-700 transition shadow-xl shadow-emerald-100 inline-block">
                Buat Artikel Sekarang
            </a>
        </div>
        @endforelse
    </div>

    <div class="mt-12 flex justify-center">
        {{ $articles->links() }}
    </div>
</div>
@endsection