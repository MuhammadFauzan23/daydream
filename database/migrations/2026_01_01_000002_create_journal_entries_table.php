<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('journal_entries', function (Blueprint $t) {
            $t->id();
            $t->string('entry_number')->unique();
            $t->date('transaction_date');
            $t->string('description');
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('business_name')->nullable();
            $t->enum('status', ['posted', 'draft'])->default('posted');
            $t->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('journal_entries');
    }
};
