<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('username')->unique();
            $t->string('email')->nullable()->unique();
            $t->string('password');
            $t->string('business_name')->nullable();
            $t->enum('role', ['Developer', 'Pemilik', 'Karyawan'])->default('Pemilik');
            $t->unsignedBigInteger('salary')->default(0);
            $t->string('phone', 30)->nullable();
            $t->rememberToken();
            $t->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
