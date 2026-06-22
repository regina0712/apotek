<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembelian_detail', function (Blueprint $table) {
            $table->id();
            $table->string('Nota', 20);
            $table->foreign('Nota')->references('Nota')->on('pembelian')->onDelete('cascade');
            $table->string('KdObat', 20);
            $table->foreign('KdObat')->references('KdObat')->on('obat')->onDelete('cascade');
            $table->integer('Jumlah');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembelian_detail');
    }
};
