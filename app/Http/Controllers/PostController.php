<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Controller untuk mengelola data Postingan (CRUD).
 * Menghubungkan permintaan HTTP dengan model Post dan merender view Inertia Vue.
 */
class PostController extends Controller
{
    /**
     * Menampilkan daftar semua postingan.
     * Mengambil data postingan terbaru dari database dan merendernya ke view Inertia.
     */
    public function index(): Response
    {
        // Mengambil seluruh data post dari database yang diurutkan dari yang terbaru (latest)
        $posts = Post::latest()->get();

        // Merender komponen Vue 'resources/js/Pages/Post/Index.vue' dengan membawa data 'posts'
        return Inertia::render('Post/Index', [
            'posts' => $posts,
        ]);
    }

    /**
     * Menampilkan halaman formulir untuk membuat postingan baru.
     */
    public function create(): Response
    {
        // Merender komponen Vue 'resources/js/Pages/Post/Create.vue'
        return Inertia::render('Post/Create');
    }

    /**
     * Menyimpan data postingan baru ke dalam database.
     *
     * @param  Request  $request  Objek request yang membawa data form input
     */
    public function store(Request $request): RedirectResponse
    {
        // Melakukan validasi input: kolom title dan content wajib diisi
        $request->validate([
            'title' => 'required',
            'content' => 'required',
        ]);

        // Menyimpan data postingan baru ke tabel posts menggunakan Mass Assignment
        $post = Post::create([
            'title' => $request->title,
            'content' => $request->content,
        ]);

        // Jika berhasil disimpan, alihkan kembali ke halaman daftar postingan dengan pesan flash notifikasi
        return Redirect::route('posts.index')->with('message', 'Data Berhasil Disimpan!');
    }

    /**
     * Menampilkan halaman formulir untuk mengedit postingan yang sudah ada.
     * Menggunakan Route Model Binding untuk langsung menemukan model Post berdasarkan ID di URL.
     *
     * @param  Post  $post  Model Post yang ditemukan otomatis berdasarkan parameter rute
     */
    public function edit(Post $post): Response
    {
        // Merender komponen Vue 'resources/js/Pages/Post/Edit.vue' dengan membawa data post yang akan diedit
        return Inertia::render('Post/Edit', [
            'post' => $post,
        ]);
    }

    /**
     * Memperbarui data postingan yang sudah ada di database.
     *
     * @param  Request  $request  Objek request berisi input terbaru
     * @param  Post  $post  Model Post yang akan diperbarui
     */
    public function update(Request $request, Post $post): RedirectResponse
    {
        // Melakukan validasi input: kolom title dan content wajib diisi
        $request->validate([
            'title' => 'required',
            'content' => 'required',
        ]);

        // Mengupdate data postingan dengan input terbaru dari request
        $post->update([
            'title' => $request->title,
            'content' => $request->content,
        ]);

        // Alihkan kembali ke halaman daftar postingan dengan pesan flash notifikasi sukses
        return Redirect::route('posts.index')->with('message', 'Data Berhasil Diupdate!');
    }

    /**
     * Menghapus postingan dari database berdasarkan ID.
     *
     * @param  int|string  $id  ID postingan yang akan dihapus
     */
    public function destroy(int|string $id): RedirectResponse
    {
        // Mencari post berdasarkan ID; jika ID tidak ditemukan, otomatis melempar 404 (Not Found)
        $post = Post::findOrFail($id);

        // Menghapus data post dari database
        $post->delete();

        // Alihkan kembali ke halaman daftar postingan dengan pesan flash notifikasi sukses
        return Redirect::route('posts.index')->with('message', 'Data Berhasil Dihapus!');
    }
}
