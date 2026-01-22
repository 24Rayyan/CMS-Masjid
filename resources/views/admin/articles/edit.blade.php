@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4">
    {{-- Header --}}
    <div class="mb-10 flex items-center justify-between">
        <div>
            <h2 class="text-3xl font-bold text-gray-800 tracking-tight">Edit Artikel</h2>
            <p class="text-gray-500 mt-1">Perbarui konten atau informasi laporan untuk jamaah.</p>
        </div>
        <a href="{{ route('admin.articles.index') }}" class="text-slate-400 hover:text-slate-600 font-bold flex items-center transition">
            <i class="fas fa-arrow-left mr-2"></i> Kembali
        </a>
    </div>

    {{-- Form Container --}}
    <div class="bg-white rounded-[2.5rem] p-10 shadow-sm border border-gray-100">
        <form action="{{ route('admin.articles.update', $article->id) }}" method="POST" enctype="multipart/form-data" id="editArticleForm">
            @csrf
            @method('PUT')

            <div class="space-y-8">
                {{-- Judul Artikel --}}
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase mb-3 tracking-widest">Judul Artikel</label>
                    <input type="text" name="title" value="{{ old('title', $article->title) }}" class="w-full p-4 bg-slate-50 rounded-2xl border-none font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500" required>
                </div>

                {{-- Kategori & Gambar --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-3 tracking-widest">Kategori</label>
                        <select name="category" class="w-full p-4 bg-slate-50 rounded-2xl border-none font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500">
                            <option value="Berita" {{ $article->category == 'Berita' ? 'selected' : '' }}>Berita Umum</option>
                            <option value="Laporan Keuangan" {{ $article->category == 'Laporan Keuangan' ? 'selected' : '' }}>Laporan Keuangan</option>
                            <option value="Artikel Dakwah" {{ $article->category == 'Artikel Dakwah' ? 'selected' : '' }}>Artikel Dakwah</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-3 tracking-widest">Ganti Thumbnail (Opsional)</label>
                        <input type="file" name="image" class="w-full p-3 bg-slate-50 rounded-2xl border-none font-bold text-slate-500 focus:ring-2 focus:ring-emerald-500">
                    </div>
                </div>

                {{-- Konten Artikel (CKEditor 5) --}}
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase mb-3 tracking-widest">Isi Konten</label>
                    <div class="ck-editor-container">
                        <textarea name="content" id="editor">{{ old('content', $article->content) }}</textarea>
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-slate-800 hover:bg-black text-white py-5 rounded-3xl font-black shadow-xl transition-all transform active:scale-95">
                        <i class="fas fa-save mr-2"></i> Perbarui Perubahan Artikel
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Styles untuk Merapikan Editor --}}
<style>
    .ck-editor__editable {
        min-height: 400px !important;
        border-radius: 0 0 1.5rem 1.5rem !important;
        padding: 0 1rem !important;
        background-color: #f8fafc !important; /* bg-slate-50 */
    }
    .ck-editor__top {
        border-radius: 1.5rem 1.5rem 0 0 !important;
        border: none !important;
        background-color: #f1f5f9 !important;
    }
    .ck.ck-editor__main>.ck-editor__editable:not(.ck-focused) {
        border-color: transparent !important;
    }
</style>

{{-- Scripts --}}
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
    ClassicEditor
    .create(document.querySelector('#editor'), {
        // Mengizinkan semua tag HTML agar tabel laporan tidak hilang
        htmlSupport: {
            allow: [
                {
                    name: /.*/,
                    attributes: true,
                    classes: true,
                    styles: true
                }
            ]
        },
        toolbar: [
            'heading', '|', 'insertTable', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', '|', 'undo', 'redo'
        ]
    })
    .catch(error => {
        console.error(error);
    });
</script>
@endsection