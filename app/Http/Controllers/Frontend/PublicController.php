<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Keuangan;
use App\Models\Agenda;
use App\Models\Article;
use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class PublicController extends Controller
{
   public function index()
{
    // 1. Mengambil Konfigurasi/Identitas Masjid dari Database
    $siteSettings = Setting::pluck('value', 'key');

    // 2. Logika Pemilihan Mode Jadwal (Otomatis vs Manual)
    $mode = $siteSettings['mode_jadwal'] ?? 'otomatis';

    if ($mode == 'otomatis') {
        // Integrasi API equran.id dengan Cache 24 jam
        $dataApi = Cache::remember('jadwal_shalat_equran', 86400, function () {
            try {
                $response = Http::timeout(10)
                    ->withoutVerifying() 
                    ->get("https://equran.id/api/v2/shalat/jadwal/1210");
                
                if ($response->successful()) {
                    $json = $response->json();
                    return $json['data'] ?? null;
                }
                return null;
            } catch (\Exception $e) {
                return null;
            }
        });

        $jadwal = $dataApi['jadwal'] ?? null;
        $lokasi = $dataApi['lokasi'] ?? 'Bandung';
    } else {
        // Mode Manual: Ambil data jam shalat yang diinput Admin di Setting
        $jadwal = [
            'subuh'   => $siteSettings['manual_subuh'] ?? '--:--',
            'dzuhur'  => $siteSettings['manual_dzuhur'] ?? '--:--',
            'ashar'   => $siteSettings['manual_ashar'] ?? '--:--',
            'maghrib' => $siteSettings['manual_maghrib'] ?? '--:--',
            'isya'    => $siteSettings['manual_isya'] ?? '--:--',
        ];
        $lokasi = $siteSettings['alamat_masjid'] ?? 'Bandung';
    }

    // 3. Mengambil 3 Artikel Terbaru untuk Beranda
    $articles = Article::latest()->take(3)->get();
    
    // 4. Mengambil 3 Agenda Mendatang (Pastikan casting datetime aktif di Model Agenda)
    $agendas = Agenda::where('waktu_mulai', '>=', now())
                ->orderBy('waktu_mulai', 'asc')
                ->take(3)->get();

    // 5. Menghitung Saldo Kas Secara Real-time
    $totalSaldo = Keuangan::where('jenis', 'masuk')->sum('nominal') 
                - Keuangan::where('jenis', 'keluar')->sum('nominal');

    return view('frontend.index', compact(
        'articles', 
        'agendas', 
        'totalSaldo', 
        'jadwal', 
        'lokasi', 
        'siteSettings'
    ));
}

public function laporanKeuangan()
{
    // Mengambil data kas masjid umum
    $laporan = \App\Models\Keuangan::latest()->paginate(10);
    $inventaris = \App\Models\Inventaris::all();
    $siteSettings = \App\Models\Setting::pluck('value', 'key');

    // LOGIKA RINGKASAN ZAKAT (Layer 1)
    $totalZakatMasuk = \App\Models\Zakat::where('type', 'in')->sum('nominal');
    $totalZakatKeluar = \App\Models\Zakat::where('type', 'out')->sum('nominal');
    $sisaKasZakat = $totalZakatMasuk - $totalZakatKeluar;

    // RINCIAN PER KATEGORI (Layer 2)
    // Pastikan mengambil kategori dari zakat yang masuk ('in')
    $rekapZakat = \App\Models\Zakat::where('type', 'in')
                    ->select('jenis_zakat', \DB::raw('SUM(nominal) as total'))
                    ->groupBy('jenis_zakat')
                    ->get();

    return view('frontend.laporan-kas', compact(
        'laporan', 
        'inventaris', 
        'siteSettings',
        'totalZakatMasuk',
        'totalZakatKeluar',
        'sisaKasZakat',
        'rekapZakat' // Variabel ini yang sebelumnya menyebabkan error
    ));
}
    public function showArticle($id)
{
    // Mengambil artikel berdasarkan ID
    $article = \App\Models\Article::findOrFail($id);
    
    // Mengambil artikel lain sebagai rekomendasi (opsional)
    $otherArticles = \App\Models\Article::where('id', '!=', $id)->latest()->take(3)->get();

    return view('frontend.articles.show', compact('article', 'otherArticles'));
}
public function allArticles()
{
    // Mengambil semua artikel dengan sistem halaman (misal: 12 artikel per halaman)
    $articles = \App\Models\Article::latest()->paginate(12);
    
    return view('frontend.articles.index', compact('articles'));
}
}