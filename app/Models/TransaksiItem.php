<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiItem extends Model
{
    protected $fillable = [
        'transaksi_id',
        'produk_id', 
        'nama_produk', 
        'harga_produk', 
        'jumlah_produk', 
        'subtotal_harga'
        ];
}
