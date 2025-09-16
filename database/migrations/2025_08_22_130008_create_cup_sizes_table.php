<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('cup_sizes', function (Blueprint $table) {
            $table->id('cupsize_id');
            $table->string('size');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('cup_sizes');
    }
};
