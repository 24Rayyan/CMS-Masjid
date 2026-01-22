<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Zakat extends Model
{
    // Tambahkan baris ini untuk mengizinkan kolom diisi secara massal
    protected $fillable = [
        'type',           // WAJIB: Agar sistem tahu ini Masuk/Keluar
        'nama_muzakki', 
        'nama_penerima',  // WAJIB: Untuk menyimpan nama Mustahik
        'jenis_zakat', 
        'nominal', 
        'keterangan'
    ];
}