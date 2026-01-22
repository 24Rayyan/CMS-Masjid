<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inventaris;
use Illuminate\Http\Request;

class InventarisController extends Controller
{
    public function index()
    {
        $items = Inventaris::orderBy('nama_barang', 'asc')->get();
        return view('admin.inventaris.index', compact('items'));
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
        'lokasi'      => 'required|string', // Pastikan baris ini ada
    ]);

    \App\Models\Inventaris::create($request->all());

    return redirect()->route('admin.inventaris.index')->with('success', 'Barang berhasil ditambahkan!');
}
}