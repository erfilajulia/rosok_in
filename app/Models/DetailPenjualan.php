<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPenjualan extends Model
{
    protected $fillable = [
        'penjualan_id',
        'barang_rosok_id',
        'berat_kg',
        'harga_jual_per_kg',
        'subtotal',
    ];

    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class);
    }

    public function barangRosok()
    {
        return $this->belongsTo(BarangRosok::class);
    }
}