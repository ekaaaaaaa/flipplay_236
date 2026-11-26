<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Pivot table untuk relasi many-to-many (koleksi media milik pengguna).
// Nama mengikuti konvensi Laravel: singular, urut alfabet -> media_user.

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('media_id')->constrained('media')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            // Pengaman terakhir di level database: pasangan media-user harus unik,
            // sehingga media yang sama tidak mungkin masuk dua kali ke koleksi yang sama.
            $table->unique(['media_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_user');
    }
};
