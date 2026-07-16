<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemasok extends Model
{
    protected $table = 'pemasok';
    protected $primaryKey = 'id_pemasok';

    protected $fillable = [
        'nama_pemasok',
        'alamat',
        'no_telepon',
    ];

    public function transaksiPembelian()
    {
        return $this->hasMany(TransaksiPembelian::class, 'id_pemasok', 'id_pemasok');
    }
}
