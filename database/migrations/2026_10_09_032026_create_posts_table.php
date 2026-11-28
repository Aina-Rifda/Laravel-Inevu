<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * File migrasi database untuk membuat tabel 'posts'.
 * Digunakan oleh Laravel Artisan Migration untuk mengelola versi skema database secara otomatis.
 */
return new class extends Migration
{
    /**
     * Menjalankan migrasi (membuat tabel 'posts' beserta struktur kolom-kolomnya).
     */
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            // Kolom ID auto-increment sebagai Primary Key tabel (tipe data BIGINT UNSIGNED)
            $table->id();

            // Kolom judul postingan bertipe VARCHAR dengan panjang maksimal 255 karakter
            $table->string('title', 255);

            // Kolom isi postingan bertipe TEXT untuk menampung teks deskripsi/konten yang panjang
            $table->text('content');

            // Menghasilkan dua kolom otomatis: 'created_at' dan 'updated_at' (tipe TIMESTAMP)
            $table->timestamps();
        });
    }

    /**
     * Membatalkan migrasi (menghapus tabel 'posts' jika perintah rollback dijalankan).
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
