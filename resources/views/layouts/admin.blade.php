<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin CMS Masjid - {{ $siteSettings['nama_masjid'] ?? 'Masjid Al-Ikhlas' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .sidebar-active { background-color: rgba(255, 255, 255, 0.1); border-left: 4px solid #10b981; }
    </style>
</head>
<body class="bg-slate-50 flex h-screen overflow-hidden">

    <aside class="w-72 bg-emerald-900 text-white flex flex-col shadow-2xl z-20">
        <div class="p-8">
            <div class="flex items-center space-x-3 mb-2">
                <span class="text-3xl"><i class="fas fa-mosque"></i></span>
                <h1 class="text-xl font-extrabold tracking-tight">CMS MASJID</h1>
            </div>
            <p class="text-emerald-400 text-xs font-bold uppercase tracking-widest opacity-60">Panel Administrasi</p>
        </div>

<nav class="flex-1 px-4 overflow-y-auto space-y-1">
    @php
        $menu = [
            ['url' => '/admin/dashboard', 'icon' => 'fa-solid fa-table-cells-large', 'label' => 'Dashboard'],
            ['url' => '/admin/keuangan', 'icon' => 'fas fa-wallet', 'label' => 'Keuangan'],
            ['url' => '/admin/agenda', 'icon' => 'fa fa-calendar', 'label' => 'Agenda Masjid'],
            ['url' => route('admin.articles.index'), 'icon' => 'fas fa-newspaper', 'label' => 'Artikel & Berita'],
            ['url' => '/admin/inventaris', 'icon' => 'fas fa-boxes-stacked', 'label' => 'Inventaris'],
            
            // MENU BARU: Kalkulator Zakat (Pisah Kas)
            ['url' => route('admin.zakat.index'), 'icon' => 'fas fa-hand-holding-heart', 'label' => 'Kalkulator Zakat'],
            
            ['url' => route('admin.settings.jadwal'), 'icon' => 'fas fa-clock', 'label' => 'Jadwal Shalat'],
        ];
    @endphp

    @foreach($menu as $item)
        <a href="{{ $item['url'] }}" 
           class="flex items-center space-x-3 p-4 rounded-xl transition-all duration-200 hover:bg-white/10 group {{ request()->is(trim($item['url'], '/').'*') ? 'sidebar-active bg-white/5 font-semibold text-white' : 'text-emerald-100/70' }}">
            <i class="{{ $item['icon'] }} w-6 text-center group-hover:scale-110 transition-transform"></i>
            <span>{{ $item['label'] }}</span>
        </a>
    @endforeach
</nav>

        <div class="p-6 space-y-3 border-t border-emerald-800">
            <a href="/admin/settings" class="flex items-center space-x-3 p-4 rounded-xl transition-all hover:bg-white/10 text-emerald-100/70 {{ request()->is('admin/settings') ? 'sidebar-active bg-white/5 font-semibold text-white' : '' }}">
                <i class="fas fa-cog w-6 text-center"></i>
                <span>Konfigurasi</span>
            </a>
            
            <form action="/logout" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center space-x-2 bg-red-500/10 hover:bg-red-500 text-red-500 hover:text-white py-3 rounded-xl transition-all font-bold border border-red-500/20">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Keluar Sistem</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 flex flex-col overflow-hidden">
        <header class="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-8 shadow-sm relative z-10">
            <div>
                <h2 class="text-sm font-semibold text-slate-400 uppercase tracking-wider">Halaman</h2>
                <p class="text-xl font-bold text-slate-800">
                    @if(request()->is('admin/dashboard')) Dashboard Utama
                    @elseif(request()->is('admin/keuangan*')) Manajemen Keuangan
                    @elseif(request()->is('admin/zakat*')) Kalkulator & Kas Zakat
                    @elseif(request()->is('admin/inventaris*')) Daftar Inventaris
                    @elseif(request()->is('admin/settings/jadwal*')) Konfigurasi Waktu Shalat
                    @elseif(request()->is('admin/settings')) Identitas Masjid
                    @else Panel Pengurus @endif
                </p>
            </div>

            <div class="flex items-center space-x-6">
                <div class="text-right">
                    <p class="text-sm font-bold text-slate-800">Admin Masjid</p>
                    <p class="text-xs text-emerald-600 font-medium">Petugas Aktif</p>
                </div>
                <div class="h-12 w-12 rounded-2xl bg-emerald-100 flex items-center justify-center border-2 border-emerald-200 shadow-sm">
                    <i class="fas fa-user-shield text-emerald-700 text-lg"></i>
                </div>
            </div>
        </header>
        
        <div class="flex-1 overflow-y-auto p-10 bg-slate-50/50">
            <div class="max-w-7xl mx-auto">
                @yield('content')
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</body>
</html>