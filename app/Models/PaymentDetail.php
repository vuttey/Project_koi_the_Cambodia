<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentDetail extends Model
{
    protected $table = 'payment_details';
    protected $primaryKey = 'paymentdetail_id';
    public $timestamps = false;

    protected $fillable = [
        'payment_method',
        'price',
        'date'
    ];

    protected $dates = [
        'date'
    ];

    public function payments()
    {
        return $this->hasMany(Payment::class, 'paymentdetail_id', 'paymentdetail_id');
    }
}