<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('obat', function (Blueprint $table) {
            $table->string('KdObat', 20)->primary();
            $table->string('NmObat');
            $table->string('Jenis')->nullable();
            $table->string('Satuan')->nullable();
            $table->integer('HargaBeli');
            $table->integer('HargaJual');
            $table->integer('Stok');
            $table->string('KdSuplier', 20);
            $table->foreign('KdSuplier')->references('KdSuplier')->on('supplier')->onDelete('cascade');
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->date('tanggal_kadaluarsa');
            $table->text('deskripsi')->nullable();
            $table->text('efek_samping')->nullable();
            $table->string('dosis')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('obat');
    }
};
