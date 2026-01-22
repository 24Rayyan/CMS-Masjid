@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4">
    <div class="flex items-center mb-8">
        <a href="{{ route('admin.articles.index') }}" class="bg-white p-2 rounded-full shadow-sm hover:bg-gray-50 transition mr-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
        </a>
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Tulis Artikel Baru</h2>
            <p class="text-gray-500 text-sm">Sampaikan informasi bermanfaat untuk jamaah Masjid Al-Ikhlas</p>
        </div>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data" class="p-8">
            @csrf

            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Judul Artikel</label>
                    <input type="text" name="title" value="{{ old('title') }}" 
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition outline-none" 
                        placeholder="Contoh: Jadwal Imsakiyah Ramadhan 1447H" required>
                    @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Gambar Sampul (Thumbnail)</label>
                    <div id="drop-zone" class="relative group cursor-pointer border-2 border-dashed border-gray-200 rounded-2xl p-8 transition-all hover:bg-emerald-50 hover:border-emerald-300">
                        <input type="file" name="image" id="image-input" class="hidden" accept="image/*">
                        
                        <div id="upload-placeholder" class="text-center">
                            <div class="bg-emerald-100 w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <p class="text-sm font-medium text-gray-700">Klik atau seret gambar ke sini</p>
                            <p class="text-xs text-gray-400 mt-1">Maksimal 2MB (JPG, PNG, WEBP)</p>
                        </div>

                        <div id="preview-container" class="hidden">
                            <img id="image-preview" src="#" alt="Preview" class="mx-auto rounded-lg max-h-64 shadow-md">
                            <button type="button" onclick="clearImage(event)" class="absolute top-4 right-4 bg-red-500 text-white p-2 rounded-full hover:bg-red-600 shadow-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Konten Artikel</label>
                    <textarea name="content" rows="12" 
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition outline-none resize-none" 
                        placeholder="Tuliskan isi berita atau pesan dakwah di sini..." required>{{ old('content') }}</textarea>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-gray-50 flex justify-end items-center gap-4">
                <a href="{{ route('admin.articles.index') }}" class="text-gray-500 font-semibold hover:text-gray-700 transition">Batal</a>
                <button type="submit" class="bg-emerald-600 text-white px-8 py-3 rounded-xl font-bold shadow-lg shadow-emerald-100 hover:bg-emerald-700 transform hover:-translate-y-0.5 transition flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                    </svg>
                    Terbitkan Artikel
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const imageInput = document.getElementById('image-input');
    const dropZone = document.getElementById('drop-zone');
    const previewContainer = document.getElementById('preview-container');
    const uploadPlaceholder = document.getElementById('upload-placeholder');
    const imagePreview = document.getElementById('image-preview');

    dropZone.onclick = () => imageInput.click();

    imageInput.onchange = function() {
        if (this.files && this.files[0]) {
            // Validasi Ukuran (2MB)
            if (this.files[0].size > 2 * 1024 * 1024) {
                alert('Ukuran file maksimal 2MB!');
                this.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = (e) => {
                imagePreview.src = e.target.result;
                previewContainer.classList.remove('hidden');
                uploadPlaceholder.classList.add('hidden');
            }
            reader.readAsDataURL(this.files[0]);
        }
    };

    function clearImage(e) {
        e.stopPropagation();
        imageInput.value = '';
        previewContainer.classList.add('hidden');
        uploadPlaceholder.classList.remove('hidden');
        imagePreview.src = '#';
    }
</script>
@endsection