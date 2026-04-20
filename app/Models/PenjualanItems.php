<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenjualanItems extends Model
{
    protected $table = 'penjualan_items';
    protected $fillable = [
        'penjualan_id',
        'qty',
        'item_id',
        'flag'
    ];

    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class, 'item_id');
    }
     public function item()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }
}
