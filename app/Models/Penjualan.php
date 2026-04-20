<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $table = 'penjualan';
    protected $appends = ['total'];
    protected $fillable = [
        'kode',
        'status',
        'total_price',
        'flag'
    ];

    public function items()
    {
        return $this->hasMany(PenjualanItems::class, 'penjualan_id')
                    ->where('flag', 1) 
                    ->with('item'); 
    }

    public function getTotalAttribute()
    {
        return $this->items->sum(function($pi) {
            return ($pi->item?->harga ?? 0) * $pi->qty;
        });
    }
}
