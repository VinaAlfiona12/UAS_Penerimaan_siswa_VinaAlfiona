<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('nilai_seleksi', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pendaftaran_id');
            $table->integer('nilai_rapor');
            $table->integer('nilai_tes');
            $table->integer('nilai_akhir');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('nilai_seleksi');
    }
};
