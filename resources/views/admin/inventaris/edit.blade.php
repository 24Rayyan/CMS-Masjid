@extends('layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto py-8 px-4">
    <div class="mb-10 flex items-center justify-between">
        <div>
            <h2 class="text-3xl font-bold text-gray-800 tracking-tight">Perbarui Data Aset</h2>
            <p class="text-gray-500 mt-1">Sesuaikan informasi atau lokasi barang inventaris masjid.</p>
        </div>
        <a href="{{ route('admin.inventaris.index') }}" class="text-slate-400 hover:text-slate-600 font-bold flex items-center transition">
            <i class="fas fa-arrow-left mr-2"></i> Kembali
        </a>
    </div>

    <div class="bg-white rounded-[2.5rem] p-10 shadow-sm border border-gray-100 relative overflow-hidden">
        <i class="fas fa-edit absolute -right-4 -top-4 text-8xl text-slate-50 opacity-50"></i>

        <form action="{{ route('admin.inventaris.update', $item->id) }}" method="POST" class="relative z-10">
            @csrf
            @method('PUT')
            
            <div class="space-y-8">
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase mb-3 tracking-widest">Informasi Barang</label>
                    <input type="text" name="nama_barang" value="{{ old('nama_barang', $item->nama_barang) }}" 
                           class="w-full p-4 bg-slate-50 rounded-2xl border-none font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500 transition" required>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-3 tracking-widest">Jumlah Unit</label>
                        <div class="relative">
                            <input type="number" name="jumlah" value="{{ old('jumlah', $item->jumlah) }}" min="1" 
                                   class="w-full p-4 bg-slate-50 rounded-2xl border-none font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500 transition" required>
                            <span class="absolute right-4 top-4 text-slate-300 font-bold text-sm">Unit</span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-3 tracking-widest">Kondisi Saat Ini</label>
                        <select name="kondisi" class="w-full p-4 bg-slate-50 rounded-2xl border-none font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500 transition">
                            <option value="Baik" {{ $item->kondisi == 'Baik' ? 'selected' : '' }}>🟢 Baik (Siap Pakai)</option>
                            <option value="Rusak Ringan" {{ $item->kondisi == 'Rusak Ringan' ? 'selected' : '' }}>🟡 Rusak Ringan (Butuh Servis)</option>
                            <option value="Rusak Total" {{ $item->kondisi == 'Rusak Total' ? 'selected' : '' }}>🔴 Rusak Total (Perlu Diganti)</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-3 tracking-widest">Lokasi Penempatan</label>
                        <input type="text" name="lokasi" value="{{ old('lokasi', $item->lokasi) }}" 
                               class="w-full p-4 bg-slate-50 rounded-2xl border-none font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500 transition" required>
                    </div>

                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-3 tracking-widest">Harga Perolehan (Satuan)</label>
                        <div class="relative">
                            <span class="absolute left-4 top-4 text-slate-400 font-bold text-sm">Rp</span>
                            <input type="number" name="harga_perolehan" value="{{ old('harga_perolehan', $item->harga_perolehan) }}" 
                                   class="w-full p-4 pl-12 bg-slate-50 rounded-2xl border-none font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500 transition">
                        </div>
                    </div>
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full bg-slate-800 hover:bg-black text-white py-5 rounded-3xl font-black shadow-xl transition-all transform active:scale-95">
                        <i class="fas fa-save mr-2"></i> Simpan Perubahan Aset
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection