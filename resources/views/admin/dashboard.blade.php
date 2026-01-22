@extends('layouts.admin')

@section('content')
<div class="max-w-6xl mx-auto py-8 px-4">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-10">
        {{-- Widget Saldo --}}
        <div class="lg:col-span-1 bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm flex flex-col justify-between">
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Total Saldo Kas</p>
                <h3 class="text-3xl font-black text-emerald-700">Rp {{ number_format($totalSaldo, 0, ',', '.') }}</h3>
            </div>
            <a href="{{ route('admin.keuangan.index') }}" class="mt-6 text-sm font-bold text-slate-400 hover:text-emerald-600 transition flex items-center">
                Lihat Detail Kas <i class="fas fa-arrow-right ml-2 text-[10px]"></i>
            </a>
        </div>

        {{-- Widget Grafik Arus Kas --}}
        <div class="lg:col-span-2 bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm">
            <h4 class="text-sm font-bold text-gray-800 mb-6">Visualisasi Arus Kas</h4>
            <div class="h-48">
                <canvas id="financialChart"></canvas>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Agenda Terdekat --}}
        <div class="lg:col-span-2 bg-white rounded-[2.5rem] p-8 border border-gray-100 shadow-sm">
            <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                <i class="far fa-calendar-alt mr-3 text-emerald-500"></i> Agenda Mendatang
            </h3>
            <div class="space-y-4">
                @forelse($agendas as $agenda)
                <div class="flex items-center p-4 bg-slate-50 rounded-2xl hover:bg-emerald-50 transition group">
                    <div class="bg-white w-12 h-12 rounded-xl flex flex-col items-center justify-center shadow-sm mr-4 group-hover:bg-emerald-500 group-hover:text-white transition">
                        <span class="text-[9px] font-bold uppercase">{{ $agenda->waktu_mulai->format('M') }}</span>
                        <span class="text-lg font-black leading-none">{{ $agenda->waktu_mulai->format('d') }}</span>
                    </div>
                    <div class="flex-1">
                        <h5 class="font-bold text-gray-800 text-sm">{{ $agenda->nama_kegiatan }}</h5>
                        <p class="text-[10px] text-gray-400 mt-0.5">{{ $agenda->waktu_mulai->format('H:i') }} WIB • {{ $agenda->lokasi }}</p>
                    </div>
                </div>
                @empty
                <p class="text-center text-slate-300 italic py-10">Tidak ada agenda dalam waktu dekat.</p>
                @endforelse
            </div>
        </div>

        {{-- Log Aktivitas Singkat --}}
        <div class="bg-slate-900 rounded-[2.5rem] p-8 text-white shadow-xl relative overflow-hidden">
            <i class="fas fa-shield-alt absolute -right-6 -bottom-6 text-9xl opacity-10"></i>
            <h3 class="text-lg font-bold mb-6 relative z-10">Keamanan Sistem</h3>
            <ul class="space-y-6 relative z-10">
                <li class="flex gap-4">
                    <div class="w-1.5 h-1.5 rounded-full bg-emerald-400 mt-1.5"></div>
                    <div>
                        <p class="text-xs font-medium text-slate-300">Laporan Transparansi Terkunci</p>
                        <p class="text-[10px] text-slate-500">Integritas data aktif</p>
                    </div>
                </li>
                <li class="flex gap-4">
                    <div class="w-1.5 h-1.5 rounded-full bg-blue-400 mt-1.5"></div>
                    <div>
                        <p class="text-xs font-medium text-slate-300">Auto-Backup Berjalan</p>
                        <p class="text-[10px] text-slate-500">Database sinkron</p>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</div>

{{-- Script Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('financialChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($grafik->pluck('bulan')) !!},
            datasets: [{
                label: 'Pemasukan',
                data: {!! json_encode($grafik->pluck('pemasukan')) !!},
                borderColor: '#10b981',
                tension: 0.4
            }, {
                label: 'Pengeluaran',
                data: {!! json_encode($grafik->pluck('pengeluaran')) !!},
                borderColor: '#f43f5e',
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { display: false }, x: { grid: { display: false } } }
        }
    });
</script>
@endsection