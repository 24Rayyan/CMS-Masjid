@extends('layouts.admin')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2 space-y-6">
        <div class="flex bg-white p-2 rounded-3xl border border-slate-100 shadow-sm w-fit">
            <button type="button" onclick="switchTab('in')" id="btn-in" class="px-8 py-3 rounded-2xl font-black text-xs uppercase tracking-widest transition-all bg-amber-500 text-white shadow-lg shadow-amber-100">Penerimaan (Muzakki)</button>
            <button type="button" onclick="switchTab('out')" id="btn-out" class="px-8 py-3 rounded-2xl font-black text-xs uppercase tracking-widest transition-all text-slate-400 hover:text-slate-600">Penyaluran (Mustahik)</button>
        </div>

        <div class="bg-white rounded-[2.5rem] p-10 shadow-sm border border-gray-100">
            <form action="{{ route('admin.zakat.store') }}" method="POST" id="zakatForm">
                @csrf
                <input type="hidden" name="type" id="form_type" value="in">
                
                <div class="space-y-6">
                    <div id="muzakki_field">
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 tracking-widest">Nama Muzakki (Pemberi)</label>
                        <input type="text" name="nama_muzakki" id="input_muzakki" placeholder="Nama Lengkap Muzakki" class="w-full p-4 bg-slate-50 rounded-2xl border-none font-bold text-slate-700 focus:ring-2 focus:ring-amber-500">
                    </div>

                    <div id="mustahik_field" class="hidden">
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 tracking-widest">Nama Mustahik (Penerima)</label>
                        <input type="text" name="nama_penerima" id="input_penerima" placeholder="Nama Lengkap/Lembaga Penerima" class="w-full p-4 bg-slate-50 rounded-2xl border-none font-bold text-slate-700 focus:ring-2 focus:ring-amber-500">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6" id="kalkulator_area">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 tracking-widest">Kategori Zakat</label>
                            <select name="jenis_zakat" id="jenis_zakat" onchange="updateKalkulatorUI()" class="w-full p-4 bg-slate-50 rounded-2xl border-none font-bold text-slate-700 focus:ring-2 focus:ring-amber-500">
                                <option value="fitrah">Zakat Fitrah (Uang)</option>
                                <option value="maal">Zakat Maal (Harta - 2.5%)</option>
                                <option value="penghasilan">Zakat Penghasilan (2.5%)</option>
                                <option value="perdagangan">Zakat Perdagangan (2.5%)</option>
                                <option value="tabungan">Zakat Simpanan (2.5%)</option>
                                <option value="rikaz">Zakat Rikaz (Temuan - 20%)</option>
                            </select>
                        </div>
                        <div id="input_nilai_container">
                            <label id="label_input_nilai" class="block text-[10px] font-black text-slate-400 uppercase mb-2 tracking-widest">Jumlah Orang (Jiwa)</label>
                            <input type="number" id="input_nilai" oninput="hitungZakatOtomatis()" placeholder="0" class="w-full p-4 bg-slate-50 rounded-2xl border-none font-bold text-slate-800 text-xl focus:ring-2 focus:ring-amber-500">
                        </div>
                    </div>

                    <div id="nominal_area" class="hidden">
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 tracking-widest">Nominal Penyaluran (Rp)</label>
                        <input type="number" id="nominal_manual" oninput="syncNominal()" placeholder="Masukkan total yang diserahkan" class="w-full p-4 bg-slate-50 rounded-2xl border-none font-bold text-red-600 text-xl focus:ring-2 focus:ring-red-500">
                    </div>

                    <div class="p-8 bg-amber-50 rounded-[2rem] border border-amber-100 flex justify-between items-center transition-all" id="display_container">
                        <div>
                            <p id="label_hasil" class="text-[10px] font-black text-amber-800 uppercase tracking-widest mb-1">Estimasi Kewajiban Zakat:</p>
                            <h3 id="display_hasil" class="text-4xl font-black text-amber-600 tracking-tighter">Rp 0</h3>
                        </div>
                        <input type="hidden" name="nominal" id="input_nominal" value="0">
                        <div class="h-16 w-16 bg-white rounded-2xl flex items-center justify-center text-amber-500 shadow-sm border border-amber-100">
                            <i id="icon_hasil" class="fas fa-calculator text-2xl transition-transform duration-300"></i>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-slate-800 hover:bg-black text-white py-5 rounded-3xl font-black shadow-xl transition-all transform active:scale-95">
                        <i class="fas fa-save mr-2"></i> Simpan Transaksi Zakat
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="space-y-6">
        <div class="bg-amber-500 text-white p-8 rounded-[2.5rem] shadow-xl relative overflow-hidden group">
            <p class="text-[10px] font-black uppercase tracking-[0.2em] mb-1 opacity-80 text-center">Saldo Kas Zakat</p>
            <h2 class="text-3xl font-black italic text-center">Rp {{ number_format($totalZakat, 0, ',', '.') }}</h2>
            <i class="fas fa-hand-holding-heart absolute -right-6 -bottom-6 text-8xl opacity-10 group-hover:scale-110 transition-transform"></i>
        </div>

        <div class="bg-white rounded-[2.5rem] p-6 shadow-sm border border-slate-100 flex flex-col h-[500px]">
            <div class="flex items-center justify-between mb-6 px-2">
                <h3 class="text-xs font-black text-slate-800 uppercase tracking-widest">Riwayat Terakhir</h3>
                <i class="fas fa-history text-slate-300"></i>
            </div>
            
            <div class="flex-1 overflow-y-auto pr-2 space-y-4 custom-scrollbar">
                @forelse($riwayatZakat as $z)
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 hover:border-amber-200 transition-colors">
                    <div class="flex justify-between items-start mb-1">
                        <span class="text-[9px] font-black uppercase tracking-tighter {{ $z->type == 'in' ? 'text-emerald-500' : 'text-red-500' }}">
                            {{ $z->type == 'in' ? 'Penerimaan' : 'Penyaluran' }}
                        </span>
                        <span class="text-[9px] text-slate-400 font-bold">{{ $z->created_at->format('d/m/y') }}</span>
                    </div>
                    <h4 class="text-xs font-black text-slate-800 truncate">
                        {{ $z->type == 'in' ? $z->nama_muzakki : $z->nama_penerima }}
                    </h4>
                    <div class="flex justify-between items-center mt-2">
                        <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">{{ $z->jenis_zakat }}</span>
                        <span class="text-xs font-black {{ $z->type == 'in' ? 'text-emerald-600' : 'text-red-600' }}">
                            {{ $z->type == 'in' ? '+' : '-' }} {{ number_format($z->nominal, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
                @empty
                <div class="flex flex-col items-center justify-center h-full text-slate-300 opacity-50">
                    <i class="fas fa-receipt text-4xl mb-2"></i>
                    <p class="text-[10px] font-bold uppercase tracking-widest text-center">Belum ada data</p>
                </div>
                @endforelse
            </div>
        </div>

        {{-- FITUR BARU: TOMBOL PUBLIKASI ARTIKEL ZAKAT --}}
        <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-slate-100 border-dashed">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-4 text-center">Publikasi Transparansi</p>
            <form action="{{ route('admin.publish.zakat') }}" method="POST">
                @csrf
                <button type="submit" onclick="showLoading()" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white py-4 rounded-2xl font-black text-[11px] uppercase tracking-widest transition-all shadow-lg shadow-emerald-50 active:scale-95">
                    <i class="fas fa-bullhorn mr-2"></i> Publikasikan Laporan Zakat
                </button>
            </form>
            <p class="text-[9px] text-slate-400 italic mt-3 text-center px-4 leading-relaxed">
                *Klik untuk membuat artikel berita otomatis berdasarkan ringkasan saldo zakat saat ini.
            </p>
        </div>
    </div>
</div>

<script>
    const HARGA_FITRAH = 45000;

    // --- LOGIKA KALKULATOR ZAKAT ---
    function updateKalkulatorUI() {
        const jenis = document.getElementById('jenis_zakat').value;
        const label = document.getElementById('label_input_nilai');
        const input = document.getElementById('input_nilai');

        if (jenis === 'fitrah') {
            label.innerText = "Jumlah Orang (Jiwa)";
            input.placeholder = "Contoh: 4";
        } else if (jenis === 'rikaz') {
            label.innerText = "Nilai Harta Karun (Rp)";
            input.placeholder = "Masukkan nilai temuan";
        } else {
            label.innerText = "Total Nilai Harta/Penghasilan (Rp)";
            input.placeholder = "Masukkan total saldo/harta";
        }
        hitungZakatOtomatis();
    }

    function hitungZakatOtomatis() {
        const formType = document.getElementById('form_type');
        if (!formType || formType.value === 'out') return; 

        const jenis = document.getElementById('jenis_zakat').value;
        const nilai = document.getElementById('input_nilai').value || 0;
        let hasil = 0;

        if (jenis === 'fitrah') {
            hasil = nilai * HARGA_FITRAH;
        } else if (jenis === 'rikaz') {
            hasil = nilai * 0.20;
        } else {
            hasil = nilai * 0.025;
        }

        document.getElementById('display_hasil').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(hasil);
        document.getElementById('input_nominal').value = hasil;
    }

    function syncNominal() {
        const manualVal = document.getElementById('nominal_manual').value || 0;
        document.getElementById('display_hasil').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(manualVal);
        document.getElementById('input_nominal').value = manualVal;
    }

    function switchTab(type) {
        const btnIn = document.getElementById('btn-in');
        const btnOut = document.getElementById('btn-out');
        const muzakkiField = document.getElementById('muzakki_field');
        const mustahikField = document.getElementById('mustahik_field');
        const formType = document.getElementById('form_type');
        const iconHasil = document.getElementById('icon_hasil');
        
        const kalkulatorArea = document.getElementById('kalkulator_area');
        const manualArea = document.getElementById('nominal_area');
        const displayContainer = document.getElementById('display_container');
        const labelHasil = document.getElementById('label_hasil');

        formType.value = type;

        if(type === 'in') {
            btnIn.classList.add('bg-amber-500', 'text-white', 'shadow-lg');
            btnIn.classList.remove('text-slate-400');
            btnOut.classList.remove('bg-amber-500', 'text-white', 'shadow-lg');
            btnOut.classList.add('text-slate-400');
            
            muzakkiField.classList.remove('hidden');
            mustahikField.classList.add('hidden');
            kalkulatorArea.classList.remove('hidden');
            manualArea.classList.add('hidden');
            
            displayContainer.className = "p-8 bg-amber-50 rounded-[2rem] border border-amber-100 flex justify-between items-center";
            labelHasil.innerText = "Estimasi Kewajiban Zakat:";
            iconHasil.className = "fas fa-calculator text-2xl text-amber-500";
            updateKalkulatorUI();
        } else {
            btnOut.classList.add('bg-amber-500', 'text-white', 'shadow-lg');
            btnOut.classList.remove('text-slate-400');
            btnIn.classList.remove('bg-amber-500', 'text-white', 'shadow-lg');
            btnIn.classList.add('text-slate-400');
            
            mustahikField.classList.remove('hidden');
            muzakkiField.classList.add('hidden');
            kalkulatorArea.classList.add('hidden');
            manualArea.classList.remove('hidden');
            
            displayContainer.className = "p-8 bg-red-50 rounded-[2rem] border border-red-100 flex justify-between items-center";
            labelHasil.innerText = "Nominal Yang Disalurkan:";
            iconHasil.className = "fas fa-hand-holding-heart text-2xl text-red-500";
            document.getElementById('display_hasil').innerText = 'Rp 0';
            document.getElementById('input_nominal').value = 0;
            document.getElementById('nominal_manual').value = '';
        }
    }

    // --- NOTIFIKASI & LOADING (SWEETALERT2) ---

    function showLoading() {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Sedang Memproses...',
                text: 'Harap tunggu, laporan sedang dikonversi menjadi artikel.',
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading()
                },
                customClass: {
                    popup: 'rounded-[2.5rem]',
                }
            });
        }
    }

    // Inisialisasi awal UI & Notifikasi Sukses
    document.addEventListener('DOMContentLoaded', function() {
        updateKalkulatorUI();

        // Cek apakah ada session success
        @if(session('success'))
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Berhasil!',
                    text: "{{ session('success') }}",
                    icon: 'success',
                    confirmButtonText: 'Oke',
                    confirmButtonColor: '#10b981',
                    customClass: {
                        popup: 'rounded-[2.5rem]',
                        confirmButton: 'rounded-2xl px-8 py-3 font-bold'
                    }
                });
            }
        @endif
    });
</script>

@endsection