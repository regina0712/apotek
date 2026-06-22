<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembelian', function (Blueprint $table) {
            $table->string('Nota', 20)->primary();
            $table->dateTime('TglNota');
            $table->string('KdSuplier', 20);
            $table->foreign('KdSuplier')->references('KdSuplier')->on('supplier')->onDelete('cascade');
            $table->integer('Diskon')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembelian');
    }
};
