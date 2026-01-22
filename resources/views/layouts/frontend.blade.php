<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masjid Al-Ikhlas - Sistem Informasi Manajemen</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">
   <nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-slate-100 shadow-sm">
    <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">
        <a href="/" class="flex items-center space-x-3 group">
            <div class="h-10 w-10 bg-emerald-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-emerald-200 group-hover:rotate-12 transition-transform duration-300">
                <i class="fas fa-mosque"></i>
            </div>
            <span class="text-xl font-black text-slate-800 tracking-tighter">
                {{ $siteSettings['nama_masjid'] ?? 'Masjid Al-Ikhlas' }}
            </span>
        </a>

        <div class="hidden md:flex items-center space-x-1">
            <a href="/" 
               class="px-4 py-2 rounded-xl text-sm font-bold transition-all duration-300 {{ request()->is('/') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}">
                Beranda
            </a>
            
            <a href="{{ route('frontend.laporan') }}" 
               class="px-4 py-2 rounded-xl text-sm font-bold transition-all duration-300 {{ request()->is('laporan-kas') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}">
                Transparansi Kas
            </a>

            <div class="h-6 w-[1px] bg-slate-200 mx-4"></div>
            
            <a href="/login" 
               class="bg-slate-900 text-white px-6 py-2.5 rounded-xl text-sm font-black hover:bg-emerald-600 hover:shadow-lg hover:shadow-emerald-200 transition-all duration-300 uppercase tracking-widest">
                <i class="fas fa-user-shield mr-2 text-[10px]"></i> Login
            </a>
        </div>

        <div class="md:hidden">
            <button class="text-slate-800 p-2">
                <i class="fas fa-bars text-xl"></i>
            </button>
        </div>
    </div>
</nav>
    <main class="flex-grow container mx-auto max-w-6xl px-4 py-8">
        @yield('content')
    </main>

<footer class="bg-slate-900 text-white py-12 px-4 mt-20">
    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-12">
        <div>
            <h3 class="text-xl font-black mb-4">
                {{ $siteSettings['nama_masjid'] ?? 'Masjid Al-Ikhlas' }}
            </h3>
            <p class="text-slate-400 text-sm leading-relaxed">
                {{ $siteSettings['deskripsi_masjid'] ?? 'Membangun Umat, Menebar Manfaat. Sistem Informasi Manajemen Masjid Terintegrasi.' }}
            </p>
        </div>

        <div>
            <h3 class="text-lg font-bold mb-4">Akses Cepat</h3>
            <ul class="space-y-2 text-slate-400 text-sm">
                <li><a href="#" class="hover:text-emerald-400 transition">Jadwal Shalat</a></li>
                <li><a href="/laporan-kas" class="hover:text-emerald-400 transition">Laporan Kas</a></li>
                <li><a href="/login" class="hover:text-emerald-400 transition">Area Pengurus</a></li>
            </ul>
        </div>

        <div>
            <h3 class="text-lg font-bold mb-4">Lokasi</h3>
            <p class="text-slate-400 text-sm leading-relaxed">
                {{ $siteSettings['alamat'] ?? 'Kota Bandung, Jawa Barat' }}<br>
                Kota Bandung, Jawa Barat <br> Indonesia
            </p>
        </div>
    </div>

    <div class="max-w-6xl mx-auto mt-12 pt-8 border-t border-slate-800 text-center text-slate-500 text-[10px] font-medium uppercase tracking-widest">
        &copy; 2026 CMS {{ $siteSettings['nama_masjid'] ?? 'Masjid Al-Ikhlas' }}. Dikembangkan dengan Laravel 12 & MariaDB.
    </div>
</footer>

</body>
</html>