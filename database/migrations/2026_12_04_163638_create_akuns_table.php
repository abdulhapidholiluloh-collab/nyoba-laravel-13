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
    Schema::create('akuns', function (Blueprint $table) {
        $table->id(); // otomatis id auto-increment
        $table->string('nama');
        $table->string('email')->unique();
        $table->string('pw');
        $table->enum('role', ['administrator', 'pengguna'])->default('pengguna');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('akuns');
    }
};
