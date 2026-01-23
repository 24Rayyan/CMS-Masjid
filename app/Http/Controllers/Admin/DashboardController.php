<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Keuangan;
use App\Models\Agenda;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
public function index()
    {
        // PERBAIKAN SALDO: Menghitung selisih masuk dan keluar agar sinkron dengan Frontend
        $totalMasuk = Keuangan::where('jenis', 'masuk')->sum('nominal') ?? 0;
        $totalKeluar = Keuangan::where('jenis', 'keluar')->sum('nominal') ?? 0;
        $totalSaldo = $totalMasuk - $totalKeluar;
        
        // Mengambil 5 agenda terdekat tanpa filter tanggal ketat agar pasti muncul di dashboard
        $agendas = Agenda::orderBy('waktu_mulai', 'asc')
                    ->take(5)
                    ->get();

        // Query Grafik khusus SQLite menggunakan strftime
        $grafik = Keuangan::select(
            DB::raw("strftime('%m', tanggal) as bulan_num"),
            DB::raw("SUM(CASE WHEN jenis = 'masuk' THEN nominal ELSE 0 END) as pemasukan"),
            DB::raw("SUM(CASE WHEN jenis = 'keluar' THEN nominal ELSE 0 END) as pengeluaran")
        )
        ->where('tanggal', '>=', now()->subMonths(6))
        ->groupBy('bulan_num')
        ->orderBy('bulan_num', 'asc')
        ->get();

        // Mapping nomor bulan ke nama bulan (January, February, dsb)
        $grafik = $grafik->map(function($item) {
            $item->bulan = date('F', mktime(0, 0, 0, (int)$item->bulan_num, 10));
            return $item;
        });

        // 1. Ambil SATU agenda paling dekat untuk Highlight
    $agendaHighlight = \App\Models\Agenda::where('waktu_mulai', '>=', now())
                        ->orderBy('waktu_mulai', 'asc')
                        ->first();

    // 2. Ambil sisanya (maksimal 4) untuk ditampilkan di Timeline
    // Jika ada highlight, kita lewati (skip) satu agar tidak duplikat
    $queryTimeline = \App\Models\Agenda::where('waktu_mulai', '>=', now())
                        ->orderBy('waktu_mulai', 'asc');
    
    if ($agendaHighlight) {
        $queryTimeline->skip(1);
    }

    $agendas = $queryTimeline->take(4)->get();

    return view('admin.dashboard', compact('totalSaldo', 'agendas', 'grafik', 'agendaHighlight'));
    }
}