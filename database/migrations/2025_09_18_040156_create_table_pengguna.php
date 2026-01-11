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
        Schema::create('penggunas', function (Blueprint $table) {
            $table->id('pengguna_id'); // primary key
            $table->string('nama'); // nama lengkap pengguna
            $table->string('email')->unique(); // email unik untuk login
            $table->string('no_hp', 20)->nullable(); // nomor HP
            $table->string('alamat')->nullable(); // alamat pengguna
            $table->string('role', 50)->default('tamu'); // peran pengguna (admin, staf, tamu, dll)
            $table->string('password'); // kata sandi (bcrypt)
            $table->timestamps(); // created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penggunas');
    }
};
