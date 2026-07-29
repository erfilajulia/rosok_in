<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarangRosok extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_barang',
        'jenis_barang',
        'berat_kg',
        'harga_per_kg',
        'tanggal_masuk',
        'status',
        'keterangan',
        'input_by',
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
    ];

    // User yang menginput barang
    public function inputOleh()
    {
        return $this->belongsTo(User::class, 'input_by');
    }

    // Relasi ke detail penjualan
    public function detailPenjualans()
    {
        return $this->hasMany(DetailPenjualan::class);
    }
}