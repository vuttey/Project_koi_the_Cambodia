<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductPrice extends Model
{
    protected $table = 'product_prices';
    protected $primaryKey = 'productprice_id';
    public $timestamps = false;

    protected $fillable = [
        'product_id',
        'cupsize_id',
        'product_price'
    ];

    public function product()
    {
        return $this->hasOne(\App\Models\ProductPrice::class, 'product_id', 'product_id');
    }

    public function cupSize()
    {
        return $this->belongsTo(CupSize::class, 'cupsize_id', 'cupsize_id');
    }
    public function currentPrice()
    {
        return $this->hasOne(\App\Models\ProductPrice::class, 'product_id', 'product_id')
                    ->latest('created_at');
    }
}