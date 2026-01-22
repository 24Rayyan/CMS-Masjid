<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Zakat; 
use App\Models\Setting;

class ZakatController extends Controller
{
    public function index()
    {
        // 1. Mengambil riwayat transaksi terakhir
        $riwayatZakat = Zakat::latest()->get();

        // 2. Logika perhitungan saldo sesuai syariat (Masuk - Keluar)
        $totalMasuk = Zakat::where('type', 'in')->sum('nominal');
        $totalKeluar = Zakat::where('type', 'out')->sum('nominal');
        
        // 3. Menghitung saldo bersih kas zakat
        $totalZakat = $totalMasuk - $totalKeluar;

        // 4. Mengirim variabel yang dibutuhkan ke View
        return view('admin.zakat.index', compact('riwayatZakat', 'totalZakat'));
    }

    public function store(Request $request)
    {
        // Validasi dinamis agar sistem fleksibel antara Muzakki dan Mustahik
        $request->validate([
            'type'          => 'required|in:in,out',
            'jenis_zakat'   => 'required',
            'nominal'       => 'required|numeric|min:1',
            // Nama Muzakki hanya wajib jika 'in', Nama Penerima hanya wajib jika 'out'
            'nama_muzakki'  => 'required_if:type,in',
            'nama_penerima' => 'required_if:type,out',
        ], [
            'nama_muzakki.required_if'  => 'Nama Muzakki wajib diisi untuk penerimaan zakat.',
            'nama_penerima.required_if' => 'Nama Penerima/Mustahik wajib diisi untuk penyaluran zakat.',
            'nominal.min'               => 'Nominal zakat harus lebih besar dari 0.'
        ]);

        // Mengambil data dan memastikan field yang tidak relevan diisi NULL agar database tidak error
        $data = [
            'type'          => $request->type,
            'jenis_zakat'   => $request->jenis_zakat,
            'nominal'       => $request->nominal,
            'keterangan'    => $request->keterangan,
            // Jika transaksi keluar (out), nama_muzakki harus eksplisit diset NULL agar tidak melanggar constraint
            'nama_muzakki'  => ($request->type == 'in') ? $request->nama_muzakki : null,
            'nama_penerima' => ($request->type == 'out') ? $request->nama_penerima : null,
        ];

        // Eksekusi simpan ke database
        Zakat::create($data);

        $pesan = $request->type == 'in' ? 'Penerimaan Zakat berhasil dicatat.' : 'Penyaluran Zakat berhasil dicatat.';
        
        return back()->with('success', $pesan);
    }
}