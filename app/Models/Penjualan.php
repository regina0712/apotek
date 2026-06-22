<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $table = 'penjualan';
    protected $primaryKey = 'Nota';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'Nota',
        'TglNota',
        'KdPelanggan',
        'Diskon',
    ];

    protected $casts = [
        'TglNota' => 'datetime',
        'Diskon' => 'integer',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'KdPelanggan', 'KdPelanggan');
    }

    public function penjualanDetail()
    {
        return $this->hasMany(PenjualanDetail::class, 'Nota', 'Nota');
    }
}
