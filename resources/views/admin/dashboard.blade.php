@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Ringkasan Dashboard</h2>
    <a href="{{ route('admin.keuangan.pdf') }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded shadow-sm text-sm transition flex items-center">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
        </svg>
        Cetak Laporan PDF
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-emerald-500">
        <div class="text-gray-500 text-sm font-medium uppercase tracking-wider">Total Saldo Kas</div>
        <div class="text-3xl font-bold text-gray-800 mt-1">Rp {{ number_format($totalSaldo, 0, ',', '.') }}</div>
    </div>
    
    <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-blue-500">
        <div class="text-gray-500 text-sm font-medium uppercase tracking-wider">Agenda Mendatang</div>
        <div class="text-3xl font-bold text-gray-800 mt-1">{{ $jumlahAgenda ?? 0 }} Kegiatan</div>
    </div>

    <div class="bg-emerald-50 p-6 rounded-xl border border-emerald-100 flex items-center justify-between">
        <div>
            <p class="text-emerald-800 font-semibold text-sm">Input Transaksi?</p>
            <p class="text-emerald-600 text-xs">Catat pemasukan/pengeluaran baru</p>
        </div>
        <a href="{{ route('admin.keuangan.create') }}" class="bg-emerald-600 text-white p-2 rounded-lg hover:bg-emerald-700">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
            </svg>
        </a>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="p-5 border-b border-gray-100">
        <h3 class="font-bold text-gray-700">{{ $transaksiTerakhir->count() }} Transaksi Terakhir</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <tbody class="divide-y divide-gray-100">
                @forelse($transaksiTerakhir as $item)
                @empty
                @endforelse
            </tbody>
        </table>
    </div>
</div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50 text-gray-600 text-sm uppercase">
                <tr>
                    <th class="py-3 px-6 font-semibold">Tanggal</th>
                    <th class="py-3 px-6 font-semibold">Keterangan</th>
                    <th class="py-3 px-6 text-right font-semibold">Nominal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($transaksiTerakhir as $item)
                <tr class="hover:bg-gray-50 transition">
                    <td class="py-4 px-6 text-sm text-gray-600">{{ $item->tanggal }}</td>
                    <td class="py-4 px-6">
                        <span class="font-medium {{ $item->jenis == 'masuk' ? 'text-emerald-700' : 'text-gray-800' }}">
                            {{ $item->keterangan }}
                        </span>
                        <br>
                        <span class="text-xs text-gray-400 capitalize">{{ $item->kategori }}</span>
                    </td>
                    <td class="py-4 px-6 text-right font-bold {{ $item->jenis == 'masuk' ? 'text-emerald-600' : 'text-red-600' }}">
                        {{ $item->jenis == 'masuk' ? '+' : '-' }} Rp {{ number_format($item->nominal, 0, ',', '.') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="py-10 text-center text-gray-400 italic">Belum ada transaksi yang tercatat.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if(session('success'))
    <div class="bg-emerald-100 border border-emerald-400 text-emerald-700 px-4 py-3 rounded relative mb-4">
        {{ session('success') }}
    </div>
@endif
@endsection