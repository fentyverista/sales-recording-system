<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table='pembayaran';
    protected $guard = 'id';
    protected $fillable = [
        'kode',
        'tgl_bayar',
        'penjualan_id',
        'nominal',
        'flag'
    ];

    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class, 'penjualan_id');
    }
}
