<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $fillable = ['kode', 'nama', 'kategori', 'harga', 'stok', 'stok_minimum'];

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }
}