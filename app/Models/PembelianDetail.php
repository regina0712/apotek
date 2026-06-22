<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PembelianDetail extends Model
{
    protected $table = 'pembelian_detail';

    protected $fillable = [
        'Nota',
        'KdObat',
        'Jumlah',
    ];

    protected $casts = [
        'Jumlah' => 'integer',
    ];

    public function pembelian()
    {
        return $this->belongsTo(Pembelian::class, 'Nota', 'Nota');
    }

    public function obat()
    {
        return $this->belongsTo(Obat::class, 'KdObat', 'KdObat');
    }
}
