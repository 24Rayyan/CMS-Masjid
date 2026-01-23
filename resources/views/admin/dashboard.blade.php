@extends('layouts.admin')

@section('content')
<div class="max-w-6xl mx-auto py-8 px-4">
    {{-- Baris 1: Statistik Interaktif --}}
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mb-10">
        {{-- Widget Saldo dengan Aksi Cepat --}}
        <div class="lg:col-span-2 bg-gradient-to-br from-emerald-600 to-teal-700 p-8 rounded-[2.5rem] text-white shadow-xl shadow-emerald-100 relative overflow-hidden group">
            <div class="relative z-10">
                <p class="text-[10px] font-black uppercase tracking-[0.2em] opacity-80 mb-2">Likuiditas Kas Masjid</p>
                <h3 class="text-4xl font-black mb-6 tracking-tight">Rp {{ number_format($totalSaldo, 0, ',', '.') }}</h3>
                
                <div class="flex gap-3">
                    <a href="{{ route('admin.keuangan.create') }}" class="bg-white/20 hover:bg-white/40 backdrop-blur-md text-white text-xs font-bold py-3 px-6 rounded-2xl transition-all">
                        <i class="fas fa-plus-circle mr-2"></i> Catat Pemasukan
                    </a>
                    <a href="{{ route('admin.keuangan.index') }}" class="bg-emerald-800/40 hover:bg-emerald-800/60 text-white text-xs font-bold py-3 px-6 rounded-2xl transition-all">
                        Riwayat Kas
                    </a>
                </div>
            </div>
            <i class="fas fa-wallet absolute -right-4 -bottom-4 text-9xl opacity-10 group-hover:scale-110 transition-transform"></i>
        </div>

        {{-- Widget Status Agenda (Informatif) --}}
        <div class="bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm flex flex-col justify-between">
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">Agenda Mendatang</p>
                <h3 class="text-4xl font-black text-slate-800">{{ $agendas->count() }}</h3>
                <p class="text-xs text-slate-400 mt-2 font-medium">Kegiatan terjadwal pekan ini</p>
            </div>
            <div class="w-full bg-slate-100 h-1.5 rounded-full mt-4 overflow-hidden">
                <div class="bg-emerald-500 h-full w-[{{ min(($agendas->count() / 10) * 100, 100) }}%]"></div>
            </div>
        </div>

        {{-- Widget Akses Cepat Inventaris --}}
        <div class="bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm flex flex-col justify-between">
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">Quick Link</p>
                <div class="grid grid-cols-2 gap-3">
                    <a href="{{ route('admin.inventaris.index') }}" class="aspect-square bg-slate-50 rounded-2xl flex flex-col items-center justify-center hover:bg-emerald-50 hover:text-emerald-600 transition group">
                        <i class="fas fa-boxes text-lg mb-2 text-slate-400 group-hover:text-emerald-500"></i>
                        <span class="text-[9px] font-black uppercase">Aset</span>
                    </a>
                    <a href="{{ route('admin.articles.create') }}" class="aspect-square bg-slate-50 rounded-2xl flex flex-col items-center justify-center hover:bg-blue-50 hover:text-blue-600 transition group">
                        <i class="fas fa-pen-nib text-lg mb-2 text-slate-400 group-hover:text-blue-500"></i>
                        <span class="text-[9px] font-black uppercase">Berita</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Baris 2: Visualisasi & Agenda --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Grafik yang Lebih Besar & Interaktif --}}
        <div class="lg:col-span-2 bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between mb-8">
                <h4 class="text-sm font-black text-slate-800 uppercase tracking-widest">Analitik Arus Kas</h4>
                <select class="text-[10px] font-bold bg-slate-50 border-none rounded-lg focus:ring-0">
                    <option>6 Bulan Terakhir</option>
                </select>
            </div>
            <div class="h-64">
                <canvas id="financialChart"></canvas>
            </div>
        </div>

        {{-- Agenda List yang Lebih "Clean" --}}
        <div class="bg-white rounded-[2.5rem] p-8 border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between mb-8">
                <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest">Timeline Agenda</h3>
                <a href="{{ route('admin.agenda.create') }}" class="text-emerald-600 hover:bg-emerald-50 p-2 rounded-xl transition">
                    <i class="fas fa-plus-circle"></i>
                </a>
            </div>
            
            <div class="space-y-6">
                @forelse($agendas as $agenda)
                <div class="flex gap-4 relative">
                    {{-- Garis Timeline --}}
                    @if(!$loop->last)
                        <div class="absolute left-[1.125rem] top-10 w-px h-10 bg-slate-100"></div>
                    @endif
                    
                    <div class="w-9 h-9 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0 font-bold text-[10px]">
                        {{ $agenda->waktu_mulai->format('d') }}
                    </div>
                    <div>
                        <h5 class="font-bold text-slate-800 text-sm leading-tight">{{ $agenda->nama_kegiatan }}</h5>
                        <p class="text-[10px] text-slate-400 mt-1 uppercase font-bold tracking-tighter">
                            <i class="far fa-clock mr-1"></i> {{ $agenda->waktu_mulai->format('H:i') }} • {{ $agenda->lokasi }}
                        </p>
                    </div>
                </div>
                @empty
                <div class="text-center py-10">
                    <p class="text-slate-300 italic text-xs">Belum ada agenda terdekat</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('financialChart').getContext('2d');
    
    // Gradient Background untuk Grafik Interaktif
    const gradientIn = ctx.createLinearGradient(0, 0, 0, 400);
    gradientIn.addColorStop(0, 'rgba(16, 185, 129, 0.2)');
    gradientIn.addColorStop(1, 'rgba(16, 185, 129, 0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($grafik->pluck('bulan')) !!},
            datasets: [{
                label: 'Pemasukan',
                data: {!! json_encode($grafik->pluck('pemasukan')) !!},
                borderColor: '#10b981',
                backgroundColor: gradientIn,
                fill: true,
                tension: 0.4,
                pointRadius: 4,
                pointHoverRadius: 6,
                pointBackgroundColor: '#fff',
                borderWidth: 3
            }, {
                label: 'Pengeluaran',
                data: {!! json_encode($grafik->pluck('pengeluaran')) !!},
                borderColor: '#f43f5e',
                fill: false,
                tension: 0.4,
                borderDash: [5, 5],
                pointRadius: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { 
                legend: { 
                    display: true,
                    position: 'top',
                    align: 'end',
                    labels: { boxWidth: 10, usePointStyle: true, font: { size: 10, weight: 'bold' } }
                },
                tooltip: {
                    backgroundColor: '#1e293b',
                    padding: 12,
                    titleFont: { size: 12, weight: 'bold' },
                    bodyFont: { size: 12 },
                    cornerRadius: 12,
                    displayColors: false
                }
            },
            scales: {
                y: { grid: { display: true, color: '#f1f5f9' }, ticks: { font: { size: 10 } } },
                x: { grid: { display: false }, ticks: { font: { size: 10, weight: 'bold' } } }
            }
        }
    });
</script>
@endsection