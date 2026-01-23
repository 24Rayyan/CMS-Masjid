@extends('layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto py-8 px-4">
    {{-- Header --}}
    <div class="mb-10 flex items-center justify-between">
        <div>
            <h2 class="text-3xl font-bold text-gray-800 tracking-tight">Tambah Transaksi Kas</h2>
            <p class="text-gray-500 mt-1">Pastikan jenis dan kategori kas sesuai untuk akurasi laporan kas masjid.</p>
        </div>
        <a href="{{ route('admin.keuangan.index') }}" class="text-slate-400 hover:text-slate-600 font-bold flex items-center transition">
            <i class="fas fa-arrow-left mr-2"></i> Kembali
        </a>
    </div>

    {{-- Form Container --}}
    <div class="bg-white rounded-[2.5rem] p-10 shadow-sm border border-gray-100 relative overflow-hidden">
        {{-- Ornamen Dekoratif --}}
        <i class="fas fa-hand-holding-usd absolute -right-4 -top-4 text-8xl text-slate-50 opacity-50"></i>

        <form action="{{ route('admin.keuangan.store') }}" method="POST" enctype="multipart/form-data" class="relative z-10">
            @csrf
            <div class="space-y-8">
                
                {{-- Baris 1: Tanggal & Keterangan --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-3 tracking-widest">Tanggal Transaksi</label>
                        <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" 
                               class="w-full p-4 bg-slate-50 rounded-2xl border-none font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500 transition" required>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-3 tracking-widest">Keterangan Singkat</label>
                        <input type="text" name="keterangan" placeholder="Contoh: Infaq Jumat / Listrik" 
                               class="w-full p-4 bg-slate-50 rounded-2xl border-none font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500 transition" required>
                    </div>
                </div>

                {{-- Baris 2: Jenis & Kategori (Interaktif) --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-3 tracking-widest">Jenis Kas</label>
                        <select name="jenis" id="jenisKas" class="w-full p-4 bg-slate-50 rounded-2xl border-none font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500 transition" required>
                            <option value="masuk" class="font-bold text-emerald-600">🟢 Uang Masuk (Pemasukan)</option>
                            <option value="keluar" class="font-bold text-red-600">🔴 Uang Keluar (Pengeluaran)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-3 tracking-widest">Kategori</label>
                        <select name="kategori" id="kategoriKas" class="w-full p-4 bg-slate-50 rounded-2xl border-none font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500 transition" required>
                            </select>
                    </div>
                </div>

                {{-- Baris 3: Nominal & Bukti --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-3 tracking-widest">Nominal (Rp)</label>
                        <div class="relative">
                            <span class="absolute left-4 top-4 text-slate-400 font-bold text-sm">Rp</span>
                            <input type="number" name="nominal" placeholder="0" 
                                   class="w-full p-4 pl-12 bg-slate-50 rounded-2xl border-none font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500 transition" required>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-3 tracking-widest">Lampiran Bukti (Max 2MB)</label>
                        <input type="file" name="bukti" id="buktiInput" 
                               class="w-full text-xs text-slate-400 file:mr-4 file:py-3 file:px-6 file:rounded-2xl file:border-0 file:text-[10px] file:font-black file:uppercase file:bg-slate-100 file:text-slate-600 hover:file:bg-emerald-50 hover:file:text-emerald-600 transition cursor-pointer">
                    </div>
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full bg-slate-800 hover:bg-black text-white py-5 rounded-3xl font-black shadow-xl transition-all transform active:scale-95">
                        <i class="fas fa-save mr-2"></i> Simpan Transaksi Kas
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    const jenisKas = document.getElementById('jenisKas');
    const kategoriKas = document.getElementById('kategoriKas');

    // Daftar Kategori per Jenis Kas
    const kategoriOptions = {
        masuk: [
            { value: 'Infaq', label: 'Infaq' },
            { value: 'Sedekah', label: 'Sedekah' },
            { value: 'Wakaf', label: 'Wakaf' },
            { value: 'Donasi Khusus', label: 'Donasi Khusus' }
        ],
        keluar: [
            { value: 'Operasional', label: 'Biaya Operasional' },
            { value: 'Pembangunan', label: 'Pembangunan/Renovasi' },
            { value: 'Listrik & Air', label: 'Tagihan Listrik & Air' },
            { value: 'Honorarium', label: 'Honor Imam & Marbot' },
            { value: 'Pemeliharaan', label: 'Pemeliharaan Alat' }
        ]
    };

    function updateKategori() {
        const selectedJenis = jenisKas.value;
        const options = kategoriOptions[selectedJenis];
        
        // Bersihkan kategori lama
        kategoriKas.innerHTML = '';
        
        // Masukkan kategori baru
        options.forEach(opt => {
            const el = document.createElement('option');
            el.value = opt.value;
            el.textContent = opt.label;
            kategoriKas.appendChild(el);
        });
    }

    // Jalankan saat halaman dimuat dan saat jenis kas berubah
    jenisKas.addEventListener('change', updateKategori);
    updateKategori();

    // Validasi Ukuran File
    document.getElementById('buktiInput').onchange = function() {
        if(this.files[0] && this.files[0].size > 2 * 1024 * 1024) {
           alert("File terlalu besar! Maksimal ukuran file adalah 2MB.");
           this.value = "";
        }
    };
</script>
@endsection