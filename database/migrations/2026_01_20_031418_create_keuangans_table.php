<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up()
{
    Schema::create('keuangans', function (Blueprint $table) {
        $table->id();
        $table->date('tanggal');
        $table->string('keterangan');
        $table->enum('jenis', ['masuk', 'keluar']); // Membedakan uang masuk/keluar
        $table->decimal('nominal', 15, 2); // Menggunakan decimal untuk akurasi uang
        $table->string('kategori'); // Contoh: Infaq Jumat, Listrik, Sedekah
        $table->timestamps();
    });
}
};
