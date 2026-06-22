<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';
    protected $primaryKey = 'KdPelanggan';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'KdPelanggan',
        'NmPelanggan',
        'Alamat',
        'Kota',
        'Telpon',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function penjualan()
    {
        return $this->hasMany(Penjualan::class, 'KdPelanggan', 'KdPelanggan');
    }
}
