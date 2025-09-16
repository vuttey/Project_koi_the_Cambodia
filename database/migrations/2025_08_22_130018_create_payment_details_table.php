<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('payment_details', function (Blueprint $table) {
            $table->id('paymentdetail_id');
            $table->string('payment_method');
            $table->decimal('price', 8, 2);
            $table->date('date');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('payment_details');
    }
};
