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
            $table->string('member_name')->nullable(); // Untuk uang masuk (opsional)
            $table->string('purpose')->nullable();     // Untuk uang keluar (opsional)
            $table->string('treasurer_name')->nullable(); // Nama bendahara
            $table->enum('type', ['in', 'out']);       // Pilihan: Masuk atau Keluar
            $table->integer('amount');                 // Nominal uang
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
