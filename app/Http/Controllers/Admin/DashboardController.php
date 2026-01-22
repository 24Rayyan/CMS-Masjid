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
    // 1. Logika menghitung saldo Kas Masjid Umum
    $pemasukan = Keuangan::where('jenis', 'masuk')->sum('nominal');
    $pengeluaran = Keuangan::where('jenis', 'keluar')->sum('nominal');
    $totalSaldo = $pemasukan - $pengeluaran;

    // 2. Logika menghitung saldo Kas Zakat (Pemisahan Entitas)
    // Karena zakat adalah dana titipan, kita hitung total akumulasinya secara terpisah
    $totalZakat = Zakat::sum('nominal');

    // 3. Ambil 5 transaksi terakhir dari Kas Umum
    $transaksiTerakhir = Keuangan::latest()->take(5)->get();

    // 4. Hitung jumlah agenda mendatang
    $jumlahAgenda = Agenda::where('waktu_mulai', '>=', now())->count();

    // Sertakan 'totalZakat' ke dalam compact agar bisa ditampilkan di Dashboard
    return view('admin.dashboard', compact(
        'totalSaldo', 
        'totalZakat', 
        'transaksiTerakhir', 
        'jumlahAgenda'
    ));
}
}