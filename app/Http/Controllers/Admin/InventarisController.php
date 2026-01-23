<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inventaris;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 

class InventarisController extends Controller
{
    public function index()
    {
        $inventaris = Inventaris::latest()->paginate(10);
        
        // Menghitung statistik aset secara real-time
        $stats = [
            'total_item' => Inventaris::sum('jumlah') ?? 0,
            // Menggunakan DB::raw untuk kalkulasi perkalian di database
            'total_nilai' => Inventaris::sum(DB::raw('jumlah * harga_perolehan')) ?? 0,
            'rusak' => Inventaris::where('kondisi', '!=', 'Baik')->count() ?? 0
        ];

        return view('admin.inventaris.index', compact('inventaris', 'stats'));
    }

    public function create()
    {
        return view('admin.inventaris.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'jumlah'      => 'required|integer|min:1',
            'kondisi'     => 'required|string',
            'lokasi'      => 'required|string',
            'harga_perolehan' => 'nullable|numeric|min:0', // Tambahkan validasi harga perolehan
        ]);

        Inventaris::create($request->all());

        return redirect()->route('admin.inventaris.index')->with('success', 'Barang berhasil ditambahkan!');
    }

    // Tambahkan fitur Edit agar manajemen inventaris maksimal
    public function edit($id)
    {
        $item = Inventaris::findOrFail($id);
        return view('admin.inventaris.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = Inventaris::findOrFail($id);
        
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'jumlah'      => 'required|integer|min:1',
            'kondisi'     => 'required|string',
            'lokasi'      => 'required|string',
        ]);

        $item->update($request->all());

        return redirect()->route('admin.inventaris.index')->with('success', 'Aset berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $item = Inventaris::findOrFail($id);
        $item->delete();
        // Menampilkan feedback sukses setelah penghapusan
        return back()->with('success', 'Aset berhasil dihapus dari daftar.');
    }
}