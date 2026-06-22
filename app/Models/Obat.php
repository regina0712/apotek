<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Supplier;
use App\Models\PenjualanDetail;
use App\Models\PembelianDetail;

class Obat extends Model
{
    protected $table = 'obat';
    protected $primaryKey = 'KdObat';
    public $incrementing = false;
    protected $keyType = 'string';

    // ✅ kolom yang dapat di‑mass‑assign
    protected $fillable = [
        'KdObat',
        'NmObat',
        'Jenis',
        'Satuan',
        'HargaBeli',
        'HargaJual',
        'Stok',
        'KdSuplier',
        'status',
        'tanggal_kadaluarsa',
        'deskripsi',
        'efek_samping',
        'dosis',
        'gambar',
    ];

    // ✅ cast tipe data
    protected $casts = [
        'HargaBeli'        => 'integer',
        'HargaJual'        => 'integer',
        'Stok'             => 'integer',
        'tanggal_kadaluarsa'=> 'date',
    ];

    // Relasi ke tabel supplier
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'KdSuplier', 'KdSuplier');
    }

    // Relasi detail penjualan
    public function penjualanDetail()
    {
        return $this->hasMany(PenjualanDetail::class, 'KdObat', 'KdObat');
    }

    // Relasi detail pembelian
    public function pembelianDetail()
    {
        return $this->hasMany(PembelianDetail::class, 'KdObat', 'KdObat');
    }
}
