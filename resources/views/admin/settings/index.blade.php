@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto bg-white p-8 rounded-xl shadow-sm border border-gray-100">
    <div class="flex items-center justify-between mb-8">
        <h3 class="text-2xl font-bold text-gray-800">Pengaturan Identitas Masjid</h3>
        <span class="bg-emerald-100 text-emerald-700 text-xs font-bold px-3 py-1 rounded-full uppercase">Konfigurasi Sistem</span>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 gap-8">
            <div class="space-y-4">
                <label class="block text-sm font-semibold text-gray-700">Nama Masjid</label>
                <input type="text" name="nama_masjid" value="{{ $settings['nama_masjid'] ?? '' }}" 
                       class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 p-3 border" 
                       placeholder="Contoh: Masjid Al-Ikhlas">
            </div>

            <div class="space-y-4">
                <label class="block text-sm font-semibold text-gray-700">Kalimat Sambutan (Banner Depan)</label>
                <textarea name="sambutan" rows="3" 
                          class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 p-3 border" 
                          placeholder="Tuliskan kalimat sambutan untuk pengunjung website...">{{ $settings['sambutan'] ?? '' }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <label class="block text-sm font-semibold text-gray-700">Email Masjid</label>
                    <input type="email" name="email_kontak" value="{{ $settings['email_kontak'] ?? '' }}" 
                           class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 p-3 border">
                </div>
                <div class="space-y-4">
                    <label class="block text-sm font-semibold text-gray-700">Nomor WhatsApp/HP</label>
                    <input type="text" name="nomor_hp" value="{{ $settings['nomor_hp'] ?? '' }}" 
                           class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 p-3 border">
                </div>
            </div>

            <div class="space-y-4">
                <label class="block text-sm font-semibold text-gray-700">Alamat Lengkap</label>
                <input type="text" name="alamat" value="{{ $settings['alamat'] ?? '' }}" 
                       class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 p-3 border">
            </div>

            <div class="pt-6 border-t border-gray-100 flex justify-end">
                <button type="submit" class="bg-emerald-600 text-white py-3 px-10 rounded-lg hover:bg-emerald-700 transition font-bold shadow-md shadow-emerald-200">
                    Simpan Perubahan
                </button>
            </div>
        </div>
    </form>
</div>
@endsection