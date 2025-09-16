<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CupSize extends Model
{
    protected $table = 'cup_sizes';
    protected $primaryKey = 'cupsize_id';
    public $timestamps = false;

    protected $fillable = [
        'size'
    ];

    public function productPrices()
    {
        return $this->hasMany(ProductPrice::class, 'cupsize_id', 'cupsize_id');
    }
}