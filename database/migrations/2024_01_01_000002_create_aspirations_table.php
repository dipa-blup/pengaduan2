<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('aspirations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('judul');
            $table->text('isi');
            $table->enum('kategori', ['akademik', 'fasilitas', 'ekstrakurikuler', 'lainnya']);
            $table->enum('status', ['pending', 'diproses', 'selesai'])->default('pending');
            $table->boolean('anonim')->default(false);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('aspirations');
    }
};