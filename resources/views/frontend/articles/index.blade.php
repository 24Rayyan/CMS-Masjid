@extends('layouts.frontend')

@section('content')
<div class="max-w-6xl mx-auto py-12 px-4">
    <div class="mb-12">
        <h2 class="text-4xl font-black text-gray-800 tracking-tighter">Seluruh Artikel & Kabar Dakwah</h2>
        <div class="h-1.5 w-20 bg-emerald-500 rounded-full mt-2"></div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @foreach($articles as $article)
        <div class="bg-white rounded-[2.5rem] overflow-hidden shadow-sm border border-gray-100 group hover:shadow-xl transition-all">
            <div class="h-52 bg-gray-200 overflow-hidden relative">
                @if($article->image)
                    <img src="{{ asset('storage/' . $article->image) }}" class="w-full h-full object-cover">
                @endif
            </div>
            <div class="p-8">
                <h3 class="text-xl font-bold mb-3 line-clamp-2 h-14 group-hover:text-emerald-700 transition">
                    {{ $article->title }}
                </h3>
                <p class="text-gray-500 text-sm line-clamp-3 mb-6">
                    {{ Str::limit(strip_tags($article->content), 100) }}
                </p>
                <a href="{{ route('frontend.articles.show', $article->id) }}" class="text-emerald-700 font-bold text-sm">
                    Baca Selengkapnya →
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