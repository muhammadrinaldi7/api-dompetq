<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            // Gunakan decimal untuk uang, 15 digit total, 2 digit di belakang koma (meskipun Rupiah jarang pakai desimal, ini best practice)
            $table->decimal('amount', 15, 2);
            $table->enum('type', ['income', 'expense']); // Redudansi yang disengaja agar query lebih cepat tanpa harus join ke tabel category
            $table->date('transaction_date');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
