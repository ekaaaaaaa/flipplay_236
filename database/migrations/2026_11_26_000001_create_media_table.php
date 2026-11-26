<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Entitas "Media" FlipPlay (Anime, Manga, Drama, Light Novel).
// Pada Modul 3 keempat jenis ini adalah class turunan dari Media (inheritance);
// di database cukup satu tabel dengan kolom "type" sebagai pembeda.

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('title')->unique();          // judul tidak boleh duplikat
            $table->string('type');                     // Anime | Manga | Drama | Light Novel
            $table->json('genres');                     // disimpan JSON, di-cast jadi array
            $table->decimal('score', 4, 2)->nullable(); // 0.00 - 10.00, boleh kosong
            $table->unsignedInteger('length');          // jumlah episode / chapter / volume
            $table->string('creator')->nullable();      // studio / penulis / negara
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
