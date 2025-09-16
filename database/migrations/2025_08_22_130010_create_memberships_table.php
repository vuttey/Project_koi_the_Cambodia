<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('memberships', function (Blueprint $table) {
            $table->id('membership_id');
            $table->string('membership_level');
            $table->integer('membership_point')->default(0);
            $table->date('expire_date');
            $table->foreignId('member_id')->unique()->constrained('members', 'member_id')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('memberships');
    }
};
