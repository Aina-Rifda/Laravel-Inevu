<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * Model Post
 *
 * Mewakili tabel 'posts' di database dan menyediakan antarmuka Eloquent ORM
 * untuk operasi Create, Read, Update, dan Delete (CRUD).
 *
 * @property int $id ID unik postingan
 * @property string $title Judul postingan
 * @property string $content Isi teks postingan
 * @property Carbon|null $created_at Waktu pembuatan
 * @property Carbon|null $updated_at Waktu terakhir diperbarui
 */
class Post extends Model
{
    /**
     * Menentukan kolom-kolom tabel yang diizinkan untuk diisi secara massal (Mass Assignment).
     * Melindungi kolom sensitif lain (seperti id, timestamps) dari manipulasi data tidak sah.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'content',
    ];
}
