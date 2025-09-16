<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Topping extends Model
{
    protected $table = 'toppings';
    protected $primaryKey = 'topping_id';
    public $timestamps = false;

    protected $fillable = [
        'topping_name',
        'topping_price'
    ];

    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class, 'topping_id', 'topping_id');
    }
}