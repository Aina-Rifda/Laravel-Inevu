<script setup>
/**
 * Komponen Halaman Index Postingan
 * Menampilkan daftar seluruh postingan dalam bentuk tabel, notifikasi flash message,
 * tombol navigasi untuk menambah data baru, serta tombol aksi Edit dan Hapus data.
 */

// Mengimpor helper dari Inertia.js untuk title browser, navigasi SPA, dan request HTTP
import { Head, Link, router } from '@inertiajs/vue3';
// Mengimpor komponen Layout utama aplikasi
import Layout from '../../Layouts/App.vue';

/**
 * Mendefinisikan 'props' yang dikirim dari PostController::index()
 * Berisi array objek data postingan dari database.
 */
defineProps({
    posts: {
        type: Array,
        required: true,
    },
});

/**
 * Fungsi untuk menghapus postingan berdasarkan ID.
 * Menampilkan konfirmasi popup browser sebelum mengirim request HTTP DELETE ke backend.
 *
 * @param {number|string} id - ID postingan yang akan dihapus
 */
function deletePost(id) {
    if (window.confirm('Yakin ingin menghapus postingan ini?')) {
        // Mengirim request DELETE ke route /posts/{id} menggunakan Inertia router
        router.delete(`/posts/${id}`);
    }
}
</script>

<template>
    <!-- Membungkus seluruh tampilan halaman di dalam Layout utama -->
    <Layout>
        <!-- Mengatur judul tab browser -->
        <Head title="Daftar Postingan" />

        <div class="space-y-6">
            <!-- Alert Notifikasi Flash Message: Muncul jika ada pesan sukses dari controller -->
            <div v-if="$page.props.flash?.message"
                 class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800"
                 role="status">
                {{ $page.props.flash.message }}
            </div>

            <!-- Kontainer Kartu Tabel Postingan -->
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <!-- Header Kartu: Judul dan Tombol Tambah Data -->
                <div class="flex flex-col gap-3 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <div>
                        <h1 class="text-xl font-semibold text-slate-900">Daftar Postingan</h1>
                        <p class="mt-1 text-sm text-slate-600">
                            Total {{ posts.length }} postingan
                        </p>
                    </div>
                    <!-- Link navigasi ke halaman form pembuatan postingan baru -->
                    <Link href="/posts/create"
                          class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        Tambah Postingan
                    </Link>
                </div>

                <!-- Tampilan Empty State: Ditampilkan jika belum ada data postingan sama sekali -->
                <div v-if="posts.length === 0" class="px-5 py-12 text-center sm:px-6">
                    <p class="font-medium text-slate-900">Belum ada postingan</p>
                    <p class="mt-1 text-sm text-slate-600">
                        Buat postingan pertama untuk melihatnya di sini.
                    </p>
                </div>

                <!-- Tabel Data Postingan: Ditampilkan jika ada data pada array posts -->
                <div v-else class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left">
                        <thead class="bg-slate-50">
                            <tr>
                                <th scope="col" class="px-5 py-3 text-xs font-semibold uppercase tracking-wide text-slate-600 sm:px-6">
                                    Judul
                                </th>
                                <th scope="col" class="px-5 py-3 text-xs font-semibold uppercase tracking-wide text-slate-600 sm:px-6">
                                    Konten
                                </th>
                                <th scope="col" class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-600 sm:px-6">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            <!-- Melakukan perulangan (loop) untuk setiap baris data postingan -->
                            <tr v-for="post in posts" :key="post.id" class="align-top">
                                <!-- Kolom Judul -->
                                <td class="whitespace-nowrap px-5 py-4 text-sm font-medium text-slate-900 sm:px-6">
                                    {{ post.title }}
                                </td>
                                <!-- Kolom Isi Konten -->
                                <td class="min-w-72 px-5 py-4 text-sm leading-6 text-slate-600 sm:px-6">
                                    <p class="max-w-3xl whitespace-pre-line">{{ post.content }}</p>
                                </td>
                                <!-- Kolom Tombol Aksi (Edit & Hapus) -->
                                <td class="whitespace-nowrap px-5 py-4 text-right text-sm sm:px-6">
                                    <div class="flex justify-end gap-2">
                                        <!-- Tombol Edit: Mengarah ke halaman form edit postingan -->
                                        <Link :href="`/posts/${post.id}/edit`"
                                              class="rounded-md border border-slate-300 px-3 py-1.5 font-medium text-slate-700 transition hover:bg-slate-50">
                                            Edit
                                        </Link>
                                        <!-- Tombol Hapus: Menjalankan fungsi deletePost() saat diklik -->
                                        <button type="button"
                                                class="rounded-md border border-red-200 px-3 py-1.5 font-medium text-red-700 transition hover:bg-red-50"
                                                @click="deletePost(post.id)">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </Layout>
</template>
