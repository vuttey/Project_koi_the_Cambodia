<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('logins', function (Blueprint $table) {
            $table->id('login_id');
            $table->string('username')->unique();
            $table->string('password');
            $table->foreignId(column: 'staff_id')->nullable()->constrained('staff', 'staff_id')->nullOnDelete();
            $table->foreignId('member_id')->nullable()->constrained('members', 'member_id')->nullOnDelete();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('logins');
    }
};
