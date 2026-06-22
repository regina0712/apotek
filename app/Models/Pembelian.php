<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembelian extends Model
{
    protected $table = 'pembelian';
    protected $primaryKey = 'Nota';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'Nota',
        'TglNota',
        'KdSuplier',
        'Diskon',
    ];

    protected $casts = [
        'TglNota' => 'datetime',
        'Diskon' => 'integer',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'KdSuplier', 'KdSuplier');
    }

    public function pembelianDetail()
    {
        return $this->hasMany(PembelianDetail::class, 'Nota', 'Nota');
    }
}
