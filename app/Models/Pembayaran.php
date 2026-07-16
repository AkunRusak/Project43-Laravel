<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';

    protected $fillable = [
        'id_transaksi',
        'jenis_transaksi',
        'tanggal_pembayaran',
        'jumlah_bayar',
        'sisa_pembayaran',
    ];
}
