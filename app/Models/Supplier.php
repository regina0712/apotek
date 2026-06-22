<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $table = 'supplier';
    protected $primaryKey = 'KdSuplier';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'KdSuplier',
        'NmSupler',
        'Alamat',
        'Kota',
        'Telpon',
    ];

    public function obat()
    {
        return $this->hasMany(Obat::class, 'KdSuplier', 'KdSuplier');
    }

    public function pembelian()
    {
        return $this->hasMany(Pembelian::class, 'KdSuplier', 'KdSuplier');
    }
}
