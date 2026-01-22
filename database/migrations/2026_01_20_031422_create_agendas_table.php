<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('agendas', function (Blueprint $table) {
        $table->id();
        $table->string('nama_kegiatan');
        $table->dateTime('waktu_mulai');
        $table->string('penceramah')->nullable();
        $table->string('lokasi')->default('Ruang Utama');
        $table->text('deskripsi')->nullable();
        $table->timestamps();
    });
}
};
