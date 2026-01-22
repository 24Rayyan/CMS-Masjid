<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Keuangan;
use Barryvdh\DomPDF\Facade\Pdf;

class KeuanganController extends Controller
{
    public function create()
    {
        return view('admin.keuangan.create');
    }

public function store(Request $request)
{
    $request->validate([
        'tanggal' => 'required|date',
        'keterangan' => 'required',
        'jenis' => 'required',
        'kategori' => 'required', // Tambahkan ini
        'nominal' => 'required|numeric',
        'bukti' => 'nullable|image|max:2048',
    ]);

    $data = $request->all();

    if ($request->hasFile('bukti')) {
        $file = $request->file('bukti');
        $namaFile = time() . '_' . $file->getClientOriginalName();
        $file->storeAs('public/bukti_kas', $namaFile);
        $data['bukti'] = $namaFile;
    }

    \App\Models\Keuangan::create($data);

    // Kembali ke Dashboard Admin
    return redirect()->route('admin.dashboard')->with('success', 'Transaksi kas berhasil dicatat!');
}
public function exportPdf()
{
    $siteSettings = \App\Models\Setting::pluck('value', 'key');
    
    // Mengambil semua data keuangan
    $data = \App\Models\Keuangan::orderBy('tanggal', 'asc')->get();
    
    // Menghitung ringkasan
    $totalMasuk = $data->where('jenis', 'masuk')->sum('nominal');
    $totalKeluar = $data->where('jenis', 'keluar')->sum('nominal');
    $saldoAkhir = $totalMasuk - $totalKeluar;

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.keuangan.pdf', [
        'siteSettings' => $siteSettings,
        'data' => $data,
        'totalMasuk' => $totalMasuk,
        'totalKeluar' => $totalKeluar,
        'saldoAkhir' => $saldoAkhir,
        'tanggalCetak' => now()->translatedFormat('d F Y')
    ]);

    return $pdf->stream('Laporan-Keuangan-' . now()->format('Y-m-d') . '.pdf');
}

public function index()
{
    // Transaksi Kas Masjid Umum
    $semuaTransaksi = \App\Models\Keuangan::latest()->paginate(10);
    
    // LAYER 1: Ringkasan Utama Zakat
    $totalZakatMasuk = \App\Models\Zakat::where('type', 'in')->sum('nominal');
    $totalZakatKeluar = \App\Models\Zakat::where('type', 'out')->sum('nominal');
    $sisaKasZakat = $totalZakatMasuk - $totalZakatKeluar; // Logika pengurangan

    // LAYER 2: Rincian Per Jenis (Hanya yang 'in')
    $rekapZakat = \App\Models\Zakat::where('type', 'in')
                    ->select('jenis_zakat', \DB::raw('SUM(nominal) as total'))
                    ->groupBy('jenis_zakat')
                    ->get();

    return view('admin.keuangan.index', compact(
        'semuaTransaksi', 
        'totalZakatMasuk', 
        'totalZakatKeluar', 
        'sisaKasZakat', 
        'rekapZakat'
    ));
}
}
