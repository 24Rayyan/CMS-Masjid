<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('zakats', function (Blueprint $table) {
            // 'in' untuk penerimaan dari Muzakki, 'out' untuk penyaluran ke Mustahik
            $table->enum('type', ['in', 'out'])->default('in')->after('id');
            $table->string('nama_penerima')->nullable()->after('nama_muzakki'); // Nama Mustahik jika type='out'
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('zakats', function (Blueprint $table) {
            //
        });
    }
};
