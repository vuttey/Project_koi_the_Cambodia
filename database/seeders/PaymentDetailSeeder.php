<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PaymentDetail;

class PaymentDetailSeeder extends Seeder
{
    public function run(): void
    {
        $now = now(); // current timestamp

        PaymentDetail::create([
            'payment_method' => 'KHQR',
            'price' => 0,
            'date' => $now,
        ]);

        PaymentDetail::create([
            'payment_method' => 'Credit Card',
            'price' => 0,
            'date' => $now,
        ]);

        PaymentDetail::create([
            'payment_method' => 'Cash',
            'price' => 0,
            'date' => $now,
        ]);
    }
}
