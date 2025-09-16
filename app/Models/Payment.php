<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table = 'payments';
    protected $primaryKey = 'payment_id';
    public $timestamps = false;

    protected $fillable = [
        'amount',
        'payment_date',
        'order_id',
        'paymentdetail_id'
    ];

    protected $dates = [
        'payment_date'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id', 'order_id');
    }

    public function paymentDetail()
    {
        return $this->belongsTo(PaymentDetail::class, 'paymentdetail_id', 'paymentdetail_id');
    }
}