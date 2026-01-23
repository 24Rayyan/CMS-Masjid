<?php

namespace App\Http\Controllers\Admin; // Pastikan namespace ini benar

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use Illuminate\Http\Request;
use Barryvdh\Dompdf\Facade\Pdf;

class AgendaController extends Controller
{
public function index(Request $request)
{
    $query = \App\Models\Agenda::query();

    // Fitur Pencarian
    if ($request->has('search')) {
        $query->where('nama_kegiatan', 'like', '%' . $request->search . '%')
              ->orWhere('penceramah', 'like', '%' . $request->search . '%');
    }

    // 1. Ambil Agenda Terdekat (Highlight) - Waktu mulai > sekarang, urutkan paling awal
    $agendaTerdekat = \App\Models\Agenda::where('waktu_mulai', '>=', now())
                        ->orderBy('waktu_mulai', 'asc')
                        ->first();

    // 2. Data Tabel: Urutkan berdasarkan ID desc agar yang baru diinput ada di paling atas
    $agendas = $query->orderBy('id', 'desc')->paginate(10);

    return view('admin.agenda.index', compact('agendas', 'agendaTerdekat'));
}

    public function create()
    {
        return view('admin.agenda.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'waktu_mulai' => 'required',
            'penceramah' => 'nullable|string',
            'lokasi' => 'required|string',
        ]);

        Agenda::create($request->all());

        return redirect()->route('admin.agenda.index')->with('success', 'Agenda berhasil ditambahkan!');
    }
    public function edit($id)
{
    $agenda = \App\Models\Agenda::findOrFail($id);
    return view('admin.agenda.edit', compact('agenda'));
}

public function update(Request $request, $id)
{
    $agenda = \App\Models\Agenda::findOrFail($id);
    $agenda->update($request->all());
    return redirect()->route('admin.agenda.index')->with('success', 'Agenda berhasil diperbarui');
}

public function cetakUndangan($id)
{
    $agenda = \App\Models\Agenda::findOrFail($id);
    
    // Panggil langsung dari namespace vendor-nya agar tidak error "not found"
    $pdf = \Barryvdh\Dompdf\Facade\Pdf::loadView('admin.agenda.undangan_pdf', compact('agenda'))
              ->setPaper('a4', 'portrait')
              ->setOptions([
                  'isRemoteEnabled' => true,
                  'chroot' => public_path(),
              ]);

    return $pdf->stream('Undangan_' . $agenda->id . '.pdf');
}
}