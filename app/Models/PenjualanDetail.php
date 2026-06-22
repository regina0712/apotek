<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenjualanDetail extends Model
{
    protected $table = 'penjualan_detail';

    protected $fillable = [
        'Nota',
        'KdObat',
        'Jumlah',
    ];

    protected $casts = [
        'Jumlah' => 'integer',
    ];

    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class, 'Nota', 'Nota');
    }

    public function obat()
    {
        return $this->belongsTo(Obat::class, 'KdObat', 'KdObat');
    }
}
