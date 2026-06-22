<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penjualan', function (Blueprint $table) {
            $table->string('Nota', 20)->primary();
            $table->dateTime('TglNota');
            $table->string('KdPelanggan', 20);
            $table->foreign('KdPelanggan')->references('KdPelanggan')->on('pelanggan')->onDelete('cascade');
            $table->integer('Diskon')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penjualan');
    }
};
