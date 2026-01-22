<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventaris extends Model
{
    use HasFactory;

    protected $table = 'inventarises';

    // PASTIKAN 'lokasi' ADA DI SINI
    protected $fillable = ['nama_barang', 'jumlah', 'kondisi', 'lokasi'];

    public function getStatusColor()
{
    return match($this->status) {
        'Perlu Diganti' => '#EF4444', // Merah
        'Rusak Ringan'  => '#F59E0B', // Kuning
        'Baik'          => '#10B981', // Hijau
        default         => '#6B7280', // Abu-abu jika tidak ada status
    };
}
}