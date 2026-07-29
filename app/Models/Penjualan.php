<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;

    protected $fillable = [
        'tanggal',
        'total',
        'oleh_user_id',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }


    // Satu transaksi memiliki banyak detail barang
    public function details()
    {
        return $this->hasMany(DetailPenjualan::class);
    }

    // User yang melakukan transaksi
    public function oleh()
    {
        return $this->belongsTo(User::class, 'oleh_user_id');
    }
}