<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('table_retur', function (Blueprint $table) {
            $table->id();
            $table->string('id_retur');
            $table->string('id_penjualan');
            $table->string('id_pelanggan');   
            $table->string('serial_number');
            $table->string('alasan_retur');
            $table->string('tanggal');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_retur');
    }
};
