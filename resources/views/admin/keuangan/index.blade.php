@extends('layouts.admin')

@section('content')
<div class="mb-12 space-y-8">
    <div class="flex items-center space-x-3">
        <div class="h-8 w-1.5 bg-amber-500 rounded-full shadow-sm shadow-amber-200"></div>
        <h3 class="text-xl font-black text-slate-800 uppercase tracking-tight">Ringkasan Kas Zakat</h3>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm relative overflow-hidden group hover:border-emerald-200 transition-all">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1">Total Pendapatan</p>
            <h4 class="text-2xl font-black text-emerald-600">Rp {{ number_format($totalZakatMasuk, 0, ',', '.') }}</h4>
            <i class="fas fa-arrow-down-long absolute -right-2 -bottom-2 text-6xl text-emerald-50 opacity-50 group-hover:translate-y-1 transition-transform"></i>
        </div>

        <div class="bg-amber-500 p-8 rounded-[2.5rem] shadow-xl shadow-amber-100 text-white relative overflow-hidden group">
            <p class="text-[10px] font-black uppercase tracking-[0.2em] mb-1 opacity-80">Sisa Kas Zakat (Net)</p>
            <h4 class="text-2xl font-black italic">Rp {{ number_format($sisaKasZakat, 0, ',', '.') }}</h4>
            <i class="fas fa-hand-holding-heart absolute -right-2 -bottom-2 text-7xl opacity-20 group-hover:rotate-12 transition-transform"></i>
        </div>

        <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm relative overflow-hidden group hover:border-red-200 transition-all">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1">Total Penyaluran</p>
            <h4 class="text-2xl font-black text-red-600">Rp {{ number_format($totalZakatKeluar, 0, ',', '.') }}</h4>
            <i class="fas fa-arrow-up-long absolute -right-2 -bottom-2 text-6xl text-red-50 opacity-50 group-hover:-translate-y-1 transition-transform"></i>
        </div>
    </div>

    <div class="space-y-4">
        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Rincian Perolehan Jenis Zakat</p>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @forelse($rekapZakat as $z)
            <div class="bg-slate-50/50 p-5 rounded-3xl border border-slate-100 flex flex-col justify-center hover:bg-white hover:shadow-md transition-all">
                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">
                    {{ str_replace('_', ' ', $z->jenis_zakat) }}
                </p>
                <h5 class="text-sm font-bold text-slate-800">Rp {{ number_format($z->total, 0, ',', '.') }}</h5>
            </div>
            @empty
            <p class="text-xs text-slate-400 italic ml-2 text-center col-span-4">Belum ada data perolehan zakat.</p>
            @endforelse
        </div>
    </div>
</div>

<hr class="mb-10 border-slate-100">

<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-black text-slate-800 tracking-tight italic">Manajemen Kas Masjid Umum</h2>
    <form action="{{ route('admin.publish.keuangan') }}" method="POST" class="inline">
    @csrf
    <button type="submit" onclick="showLoading()" class="bg-slate-800 text-white px-4 py-2 rounded-xl text-xs font-bold hover:bg-black transition shadow-sm">
        <i class="fas fa-bullhorn mr-2"></i> Push ke Berita
    </button>
</form>
    <a href="{{ route('admin.keuangan.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-2xl font-bold transition flex items-center shadow-lg shadow-emerald-100 active:scale-95">
        <i class="fas fa-plus mr-2"></i> Tambah Transaksi
    </a>
</div>

<div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-100 overflow-hidden border border-slate-50">
    <table class="w-full text-left">
        <thead class="bg-slate-50 text-slate-400 text-[10px] font-black uppercase tracking-widest">
            <tr>
                <th class="py-6 px-8">Tanggal</th>
                <th class="py-6 px-8">Keterangan</th>
                <th class="py-6 px-8">Kategori</th>
                <th class="py-6 px-8">Jenis</th>
                <th class="py-6 px-8 text-right">Nominal</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-50">
            @forelse($semuaTransaksi as $transaksi)
            <tr class="hover:bg-slate-50/50 transition-colors">
                <td class="py-6 px-8 text-sm text-slate-500 font-medium">{{ date('d/m/Y', strtotime($transaksi->tanggal)) }}</td>
                <td class="py-6 px-8">
                    <div class="text-sm font-bold text-slate-800 leading-tight">{{ $transaksi->keterangan }}</div>
                </td>
                <td class="py-6 px-8 text-[10px] font-black text-slate-400 uppercase tracking-wider">{{ $transaksi->kategori }}</td>
                <td class="py-6 px-8">
                    <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase {{ $transaksi->jenis == 'masuk' ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-600' }}">
                        {{ $transaksi->jenis }}
                    </span>
                </td>
                <td class="py-6 px-8 text-sm text-right font-black italic {{ $transaksi->jenis == 'masuk' ? 'text-emerald-600' : 'text-red-600' }}">
                    {{ $transaksi->jenis == 'masuk' ? '+' : '-' }} Rp {{ number_format($transaksi->nominal, 0, ',', '.') }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="py-20 text-center text-slate-400 italic">
                    <i class="fas fa-inbox text-4xl mb-4 opacity-10 block"></i>
                    Belum ada data transaksi kas masjid tercatat.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    @if($semuaTransaksi->hasPages())
    <div class="p-8 bg-slate-50/50 border-t border-slate-100">
        {{ $semuaTransaksi->links() }}
    </div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // 1. Fungsi Loading (Ditaruh di luar agar selalu bisa dipanggil)
    function showLoading() {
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

    // 2. Notifikasi Berhasil (Hanya muncul jika ada session success)
    @if(session('success'))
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
    @endif
</script>

@endsection