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
        Schema::create('ebooks', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Judul e-book
            $table->string('author')->nullable(); // Penulis asli e-book (opsional)
            $table->text('description')->nullable(); // Deskripsi atau sinopsis singkat
            $table->string('cover_image')->nullable(); // Path foto sampul e-book
            $table->string('file_path'); // Path file asli (PDF) yang diupload admin

            // Mencatat Admin siapa yang meng-upload (Relasi ke tabel users)
            $table->foreignId('uploaded_by')->constrained('users')->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ebooks');
    }
};
