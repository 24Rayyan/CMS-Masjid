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
            // Mengubah kolom agar boleh dikosongkan
            $table->string('nama_muzakki')->nullable()->change();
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
