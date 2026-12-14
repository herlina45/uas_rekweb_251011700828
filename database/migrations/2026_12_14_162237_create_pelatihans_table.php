<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pelatihans', function (Blueprint $table) {
            $table->id('id_pelatihan');
            $table->string('gambar')->nullable();
            $table->string('tema');
            $table->string('mentor');
            $table->string('platform');
            $table->dateTime('waktu');
            $table->string('kategori');
            $table->text('deskripsi')->nullable();
            $table->string('durasi')->nullable();
            $table->unsignedBigInteger('biaya')->default(0);
            $table->string('level')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelatihans');
    }
};