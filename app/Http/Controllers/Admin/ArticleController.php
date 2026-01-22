<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Zakat; 
use App\Models\Keuangan;
use App\Models\Article;
use Illuminate\Support\Str;
class ArticleController extends Controller
{
    // Fungsi untuk menampilkan daftar artikel (Ini yang tadi error)
public function index()
{
    // Gunakan paginate, bukan get() agar ->links() tidak error
    $articles = \App\Models\Article::latest()->paginate(9);
    
    return view('admin.articles.index', compact('articles'));
}

    // Fungsi untuk menampilkan form tambah
    public function create()
    {
        return view('admin.articles.create');
    }

    // Fungsi untuk menyimpan data ke database
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->title);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('articles', 'public');
        }

        Article::create($data);

        return redirect()->route('admin.articles.index')
                         ->with('success', 'Artikel berhasil diterbitkan!');
    }

    // Fungsi untuk menghapus artikel
    public function destroy(Article $article)
    {
        if ($article->image) {
            Storage::disk('public')->delete($article->image);
        }
        
        $article->delete();
        return back()->with('success', 'Artikel berhasil dihapus');
    }

public function publishZakat()
{
    $bulan = now()->translatedFormat('F Y');
    $slug = Str::slug("transparansi-dana-zakat-$bulan");

    // 1. DATA PENDAPATAN (Berdasarkan Jenis Zakat)
    $masuk = Zakat::where('type', 'in')->sum('nominal');
    $keluar = Zakat::where('type', 'out')->sum('nominal');
    $saldo = $masuk - $keluar;
    
    $rekapPendapatan = Zakat::where('type', 'in')
                ->select('jenis_zakat', \DB::raw('SUM(nominal) as total'))
                ->groupBy('jenis_zakat')->get();

    // 2. DATA PENYALURAN (Daftar Mustahik Bulan Ini)
    $daftarPenyaluran = Zakat::where('type', 'out')
                        ->whereMonth('created_at', now()->month)
                        ->get();

    // 3. MENYUSUN KONTEN ARTIKEL (HTML)
    $content = "<h2>Laporan Akuntabilitas Zakat - $bulan</h2>";
    $content .= "<p>Alhamdulillah, berikut adalah rincian pengelolaan dana zakat yang mencakup penerimaan dari Muzakki dan penyaluran kepada Mustahik.</p>";

    // --- TABEL PENDAPATAN ---
    $content .= "<h3 style='color: #d97706; margin-top: 25px;'>A. Penerimaan (Muzakki)</h3>";
    $content .= "<table style='width:100%; border-collapse: collapse; margin-bottom: 20px;'>";
    $content .= "<tr style='background-color: #f8fafc;'><th style='padding:10px; border:1px solid #eee; text-align:left;'>Kategori Zakat</th><th style='padding:10px; border:1px solid #eee; text-align:right;'>Total</th></tr>";
    foreach($rekapPendapatan as $r) {
        $content .= "<tr><td style='padding:10px; border-bottom:1px solid #eee;'>".ucfirst($r->jenis_zakat)."</td>";
        $content .= "<td style='padding:10px; border-bottom:1px solid #eee; text-align:right; font-weight:bold;'>Rp ".number_format($r->total, 0, ',', '.')."</td></tr>";
    }
    $content .= "</table>";

    // --- TABEL PENYALURAN ---
    $content .= "<h3 style='color: #ef4444; margin-top: 25px;'>B. Penyaluran (Mustahik)</h3>";
    if($daftarPenyaluran->count() > 0) {
        $content .= "<table style='width:100%; border-collapse: collapse;'>";
        $content .= "<tr style='background-color: #f8fafc;'><th style='padding:10px; border:1px solid #eee; text-align:left;'>Penerima Manfaat</th><th style='padding:10px; border:1px solid #eee; text-align:right;'>Nominal</th></tr>";
        foreach($daftarPenyaluran as $p) {
            $content .= "<tr><td style='padding:10px; border-bottom:1px solid #eee;'>".$p->nama_penerima."</td>";
            $content .= "<td style='padding:10px; border-bottom:1px solid #eee; text-align:right;'>Rp ".number_format($p->nominal, 0, ',', '.')."</td></tr>";
        }
        $content .= "</table>";
    } else {
        $content .= "<p style='font-style: italic; color: #94a3b8;'>Belum ada data penyaluran di bulan ini.</p>";
    }

    // --- RINGKASAN SALDO ---
    $content .= "<div style='margin-top: 30px; padding: 20px; background: #059669; color: white; border-radius: 15px;'>";
    $content .= "<p style='margin: 0; font-size: 14px;'>Sisa Saldo Kas Zakat:</p>";
    $content .= "<h2 style='margin: 0; color: white;'>Rp ".number_format($saldo, 0, ',', '.')."</h2>";
    $content .= "</div>";

    // 4. SIMPAN ATAU UPDATE ARTIKEL
$slug = Str::slug("transparansi-dana-zakat-$bulan-" . now()->format('His'));

    // 5. GUNAKAN CREATE (Bukan updateOrCreate)
    Article::create([
        'title' => "Laporan Transparansi Dana Zakat - $bulan (" . now()->format('H:i') . " WIB)",
        'slug' => $slug,
        'content' => $content,
        'is_published' => true,
        'user_id' => auth()->id(),
        'category' => 'Laporan Keuangan'
    ]);

    return back()->with('success', 'Artikel laporan baru berhasil diterbitkan!');
}

    // Publikasi Khusus Laporan Keuangan Umum
public function publishKeuangan()
{
    $bulan = now()->translatedFormat('F Y');
    // Menambahkan timestamp 'His' (JamMenitDetik) agar slug selalu unik dan tidak menimpa
    $slug = Str::slug("transparansi-kas-umum-$bulan-" . now()->format('His'));

    // Ambil Data Keuangan Umum
    $totalMasuk = Keuangan::where('jenis', 'masuk')->sum('nominal');
    $totalKeluar = Keuangan::where('jenis', 'keluar')->sum('nominal');
    $saldoAkhir = $totalMasuk - $totalKeluar;

    // Susun Konten HTML Laporan Umum
    $content = "<h2>Laporan Transparansi Kas Masjid Umum - $bulan</h2>";
    $content .= "<p>Berikut adalah ringkasan operasional kas masjid untuk periode bulan ini:</p>";
    $content .= "<div style='margin-top: 20px; padding: 20px; background: #f8fafc; border-radius: 15px;'>";
    $content .= "<table style='width:100%; border-collapse: collapse;'>";
    $content .= "<tr><td style='padding:10px; border-bottom:1px solid #eee;'>Total Pemasukan</td>";
    $content .= "<td style='padding:10px; border-bottom:1px solid #eee; text-align:right; font-weight:bold; color:#059669;'>Rp ".number_format($totalMasuk, 0, ',', '.')."</td></tr>";
    $content .= "<tr><td style='padding:10px; border-bottom:1px solid #eee;'>Total Pengeluaran</td>";
    $content .= "<td style='padding:10px; border-bottom:1px solid #eee; text-align:right; font-weight:bold; color:#ef4444;'>- Rp ".number_format($totalKeluar, 0, ',', '.')."</td></tr>";
    $content .= "<tr style='background:#f1f5f9;'><td style='padding:10px; font-weight:black;'>Sisa Saldo Kas</td>";
    $content .= "<td style='padding:10px; text-align:right; font-weight:black; font-size:1.2rem;'>Rp ".number_format($saldoAkhir, 0, ',', '.')."</td></tr>";
    $content .= "</table></div>";
    $content .= "<p style='margin-top: 20px; font-style: italic; color: #64748b;'>*Laporan ini diterbitkan secara otomatis oleh sistem administrasi masjid.</p>";

    // Selalu gunakan create agar menjadi artikel baru
    Article::create([
        'title' => "Laporan Kas Masjid Umum - $bulan (" . now()->format('H:i') . " WIB)",
        'slug' => $slug,
        'content' => $content,
        'is_published' => true,
        'user_id' => auth()->id(),
        'category' => 'Berita'
    ]);

    return back()->with('success', 'Laporan Kas Umum baru berhasil diterbitkan!');
}

public function edit($id)
{
    $article = Article::findOrFail($id);

    // Cek apakah artikel adalah laporan otomatis (Zakat/Keuangan)
    $isLocked = Str::contains(strtolower($article->category), 'laporan') || 
                Str::contains(strtolower($article->title), ['transparansi', 'zakat', 'kas']);

    if ($isLocked) {
        return redirect()->route('admin.articles.index')
            ->with('error', 'Laporan transparansi tidak dapat diedit untuk menjaga integritas data.');
    }

    return view('admin.articles.edit', compact('article'));
}

public function update(Request $request, $id)
{
    $article = Article::findOrFail($id);
    
    // Proteksi tambahan di level server saat proses simpan
    $isLocked = Str::contains(strtolower($article->category), 'laporan') || 
                Str::contains(strtolower($article->title), ['transparansi', 'zakat', 'kas']);

    if ($isLocked) {
        return redirect()->route('admin.articles.index')
            ->with('error', 'Perubahan ditolak. Laporan transparansi bersifat permanen.');
    }

    $request->validate([
        'title' => 'required',
        'content' => 'required',
        'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
    ]);

    $data = $request->only(['title', 'content', 'category']);
    
    // Update slug jika judul berubah dengan timestamp unik
    if ($article->title !== $request->title) {
        $data['slug'] = Str::slug($request->title) . '-' . now()->format('His');
    }

    if ($request->hasFile('image')) {
        if ($article->image) {
            Storage::disk('public')->delete($article->image);
        }
        $data['image'] = $request->file('image')->store('articles', 'public');
    }

    $article->update($data);

    return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil diperbarui!');
}
    
}