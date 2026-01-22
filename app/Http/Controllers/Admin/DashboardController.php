<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Keuangan;
use App\Models\Agenda;
use App\Models\Zakat;

class DashboardController extends Controller
{
public function index()
{
    // Mengambil data saldo terakhir
    $totalSaldo = \App\Models\Keuangan::sum('nominal') ?? 0;
    
    // Mengambil 5 agenda terdekat
    $agendas = \App\Models\Agenda::where('waktu_mulai', '>=', now())
                ->orderBy('waktu_mulai', 'asc')
                ->take(5)
                ->get();

    // PERBAIKAN UNTUK SQLITE: Menggunakan strftime untuk mengambil nama bulan
    $grafik = \App\Models\Keuangan::select(
        \Illuminate\Support\Facades\DB::raw("strftime('%m', tanggal) as bulan_num"),
        \Illuminate\Support\Facades\DB::raw("SUM(CASE WHEN nominal > 0 THEN nominal ELSE 0 END) as pemasukan"),
        \Illuminate\Support\Facades\DB::raw("SUM(CASE WHEN nominal < 0 THEN ABS(nominal) ELSE 0 END) as pengeluaran")
    )
    ->where('tanggal', '>=', now()->subMonths(6))
    ->groupBy('bulan_num')
    ->orderBy('bulan_num', 'asc')
    ->get();

    // Mapping nomor bulan ke nama bulan agar tetap bagus di grafik
    $grafik = $grafik->map(function($item) {
        $item->bulan = date('F', mktime(0, 0, 0, $item->bulan_num, 10));
        return $item;
    });

    return view('admin.dashboard', compact('totalSaldo', 'agendas', 'grafik'));
}
}