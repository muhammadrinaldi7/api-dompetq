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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            // foreignId mengikat otomatis ke tabel users, cascadeOnDelete berarti 
            // jika user dihapus, semua kategorinya ikut terhapus otomatis.
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->enum('type', ['income', 'expense']); // Hanya boleh diisi 'income' atau 'expense'
            $table->string('icon')->nullable(); // Opsional untuk menyimpan nama icon dari React Native
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
