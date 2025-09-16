<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    protected $table = 'order_details';
    protected $primaryKey = 'orderdetail_id';
    public $timestamps = false;

    protected $fillable = [
        'product_id',
        'topping_id',
        'addon_id',
        'order_id'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'product_id');
    }

    public function topping()
    {
        return $this->belongsTo(Topping::class, 'topping_id', 'topping_id');
    }

    public function addon()
    {
        return $this->belongsTo(Addon::class, 'addon_id', 'addon_id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id', 'order_id');
    }
}