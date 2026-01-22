@extends('layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto py-8 px-4">
    {{-- Header --}}
    <div class="mb-10 flex items-center justify-between">
        <div>
            <h2 class="text-3xl font-bold text-gray-800 tracking-tight">Tambah Aset Baru</h2>
            <p class="text-gray-500 mt-1">Daataset baru akan otomatis masuk ke perhitungan nilai aset masjid.</p>
        </div>
        <a href="{{ route('admin.inventaris.index') }}" class="text-slate-400 hover:text-slate-600 font-bold flex items-center transition">
            <i class="fas fa-arrow-left mr-2"></i> Kembali
        </a>
    </div>

    {{-- Form Container --}}
    <div class="bg-white rounded-[2.5rem] p-10 shadow-sm border border-gray-100 relative overflow-hidden">
        {{-- Ornamen Dekoratif --}}
        <i class="fas fa-box-open absolute -right-4 -top-4 text-8xl text-slate-50 opacity-50"></i>

        <form action="{{ route('admin.inventaris.store') }}" method="POST" class="relative z-10">
            @csrf
            <div class="space-y-8">
                {{-- Nama Barang --}}
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase mb-3 tracking-widest">Informasi Barang</label>
                    <input type="text" name="nama_barang" placeholder="Masukkan nama barang (Contoh: Karpet Sajadah R. Utama)" 
                           class="w-full p-4 bg-slate-50 rounded-2xl border-none font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500 transition" required>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    {{-- Jumlah --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-3 tracking-widest">Jumlah Unit</label>
                        <div class="relative">
                            <input type="number" name="jumlah" min="1" placeholder="0" 
                                   class="w-full p-4 bg-slate-50 rounded-2xl border-none font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500 transition" required>
                            <span class="absolute right-4 top-4 text-slate-300 font-bold text-sm">Unit</span>
                        </div>
                    </div>

                    {{-- Kondisi --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-3 tracking-widest">Kondisi Saat Ini</label>
                        <select name="kondisi" class="w-full p-4 bg-slate-50 rounded-2xl border-none font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500 transition">
                            <option value="Baik">🟢 Baik (Siap Pakai)</option>
                            <option value="Rusak Ringan">🟡 Rusak Ringan (Butuh Servis)</option>
                            <option value="Rusak Total">🔴 Rusak Total (Perlu Diganti)</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    {{-- Lokasi --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-3 tracking-widest">Lokasi Penempatan</label>
                        <input type="text" name="lokasi" placeholder="Contoh: Gudang Bawah atau Ruang Shalat" 
                               class="w-full p-4 bg-slate-50 rounded-2xl border-none font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500 transition" required>
                    </div>

                    {{-- Harga Perolehan (Sinkron dengan Statistik Nilai Aset) --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-3 tracking-widest">Harga Perolehan (Satuan)</label>
                        <div class="relative">
                            <span class="absolute left-4 top-4 text-slate-400 font-bold text-sm">Rp</span>
                            <input type="number" name="harga_perolehan" placeholder="0" 
                                   class="w-full p-4 pl-12 bg-slate-50 rounded-2xl border-none font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500 transition">
                        </div>
                        <p class="text-[9px] text-slate-400 mt-2 italic">*Digunakan untuk menghitung total kekayaan aset masjid.</p>
                    </div>
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full bg-slate-800 hover:bg-black text-white py-5 rounded-3xl font-black shadow-xl transition-all transform active:scale-95">
                        <i class="fas fa-save mr-2"></i> Daftarkan Aset Inventaris
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection 