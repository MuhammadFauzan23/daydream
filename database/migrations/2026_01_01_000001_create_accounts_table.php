<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('accounts', function (Blueprint $t) {
            $t->id();
            $t->string('code', 20)->unique();
            $t->string('name');
            $t->enum('type', ['Asset', 'Liability', 'Equity', 'Revenue', 'Expense']);
            $t->enum('normal_balance', ['Debit', 'Credit']);
            $t->string('description')->nullable();
            $t->string('business_name')->nullable();
            $t->boolean('is_active')->default(true);
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};
