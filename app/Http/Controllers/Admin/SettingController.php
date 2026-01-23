<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        // Mengambil semua data setting dan mengubahnya menjadi key-value pair
        $settings = Setting::pluck('value', 'key'); 
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
{
    // 1. Validasi Input
    if ($request->mode_jadwal == 'manual') {
        $request->validate([
            'manual_subuh'   => 'required',
            'manual_dzuhur'  => 'required',
            'manual_ashar'   => 'required',
            'manual_maghrib' => 'required',
            'manual_isya'    => 'required',
        ], [
            'required' => 'Waktu shalat :attribute wajib diisi jika menggunakan mode manual.'
        ]);
    }

    // 2. Mengambil semua input kecuali token CSRF
    $data = $request->except('_token');

    // 3. Looping untuk update atau create setting secara dinamis
    foreach ($data as $key => $value) {
        \App\Models\Setting::updateOrCreate(
            ['key' => $key], 
            ['value' => $value ?? '']
        );
    }

    // 4. Bersihkan Cache secara menyeluruh
    // Kita hapus semua key cache yang pernah kita buat di PublicController
    \Illuminate\Support\Facades\Cache::forget('jadwal_shalat_equran');
    \Illuminate\Support\Facades\Cache::forget('jadwal_shalat_full');
    \Illuminate\Support\Facades\Cache::forget('jadwal_shalat_api');

    return back()->with('success', 'Konfigurasi jadwal shalat berhasil diperbarui!');
}

public function editJadwal()
{
    // Mengambil semua setting dan mengubahnya menjadi array key-value
    $siteSettings = \App\Models\Setting::pluck('value', 'key');
    
    return view('admin.settings.jadwal', compact('siteSettings'));
}

// Ganti nama method 'update' menjadi 'updateJadwal' di SettingController.php
public function updateJadwal(Request $request)
{
    // 1. Validasi Input
    if ($request->mode_jadwal == 'manual') {
        $request->validate([
            'manual_subuh'   => 'required',
            'manual_dzuhur'  => 'required',
            'manual_ashar'   => 'required',
            'manual_maghrib' => 'required',
            'manual_isya'    => 'required',
        ]);
    }

    $data = $request->except('_token');

    foreach ($data as $key => $value) {
        \App\Models\Setting::updateOrCreate(
            ['key' => $key], 
            ['value' => $value ?? '']
        );
    }

    // Bersihkan Cache
    \Illuminate\Support\Facades\Cache::forget('jadwal_shalat_equran');
    \Illuminate\Support\Facades\Cache::forget('jadwal_shalat_full');

    return back()->with('success', 'Konfigurasi jadwal shalat berhasil diperbarui!');
}
    
}