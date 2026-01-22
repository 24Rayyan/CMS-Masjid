<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class SetupMasjidViews extends Command
{
    // Nama perintah yang akan dipanggil di terminal
    protected $signature = 'make:masjid-structure';

    // Deskripsi perintah
    protected $description = 'Membuat struktur folder view untuk CMS Masjid';

    public function handle()
    {
        // Daftar folder yang ingin dibuat
        $folders = [
            'resources/views/layouts',
            'resources/views/frontend/artikel',
            'resources/views/admin/keuangan',
            'resources/views/admin/agenda',
            'resources/views/admin/inventaris',
            'resources/views/auth',
            'resources/views/components',
        ];

        foreach ($folders as $folder) {
            if (!File::exists(base_path($folder))) {
                File::makeDirectory(base_path($folder), 0755, true);
                $this->info("Berhasil membuat folder: {$folder}");
            } else {
                $this->warn("Folder sudah ada: {$folder}");
            }
        }

        // Contoh membuat file layout dasar secara otomatis
        $layoutPath = base_path('resources/views/layouts/admin.blade.php');
        if (!File::exists($layoutPath)) {
            File::put($layoutPath, "\n<div class='sidebar'></div>\n<main>@yield('content')</main>");
            $this->info("File layouts/admin.blade.php telah dibuat.");
        }

        $this->comment('Struktur CMS Masjid selesai disiapkan!');
    }
}