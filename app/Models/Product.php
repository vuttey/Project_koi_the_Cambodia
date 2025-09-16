<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'product_id';
    public $timestamps = false;

    protected $fillable = [
        'product_name',
        'category_id',
        'description',
        'image'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }

    public function prices()
    {
        return $this->hasMany(ProductPrice::class, 'product_id', 'product_id');
    }

    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class, 'product_id', 'product_id');
    }
    public function show($id)
    {
        $product = Product::with('prices.cupSize')->findOrFail($id);

        return view('product-detail', compact('product'));
    }
}