<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    use HasFactory;

    protected $fillable = ['nama_kegiatan', 'waktu_mulai', 'penceramah', 'lokasi','keterangan'];

    // TAMBAHKAN INI: Memastikan waktu_mulai dianggap sebagai tanggal
    protected $casts = [
        'waktu_mulai' => 'datetime',
    ];
}