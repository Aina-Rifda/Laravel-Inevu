<script setup>
/**
 * Komponen Halaman Tambah Postingan (Create)
 * Menyediakan antarmuka formulir input untuk membuat postingan baru,
 * validasi data dari server, dan pengiriman request ke backend.
 */

// Mengimpor helper dari Inertia.js untuk title browser, tautan navigasi, dan router HTTP
import { Head, Link, router } from '@inertiajs/vue3';
// Mengimpor fungsi reactive dari Vue 3 untuk membuat state form yang reaktif
import { reactive } from 'vue';
// Mengimpor komponen Layout utama aplikasi
import Layout from '../../Layouts/App.vue';

/**
 * Menerima properti 'errors' yang dikirim otomatis oleh Laravel jika validasi gagal
 */
defineProps({
    errors: {
        type: Object,
        default: () => ({}),
    },
});

/**
 * State form reaktif untuk menampung input pengguna
 */
const post = reactive({
    title: '',
    content: '',
});

/**
 * Fungsi untuk mengirim data form ke backend via HTTP POST
 */
function storePost() {
    // Mengirim data 'post' ke endpoint rute /posts
    router.post('/posts', post);
}

/**
 * Fungsi untuk mereset seluruh isian formulir ke kondisi kosong
 */
function resetPost() {
    post.title = '';
    post.content = '';
}
</script>

<template>
    <!-- Membungkus halaman di dalam layout utama -->
    <Layout>
        <!-- Mengatur judul halaman pada browser -->
        <Head title="Tambah Postingan" />

        <!-- Bagian Kartu Formulir -->
        <section class="mx-auto max-w-3xl overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <!-- Header Formulir -->
            <div class="border-b border-slate-200 px-5 py-5 sm:px-7">
                <h1 class="text-xl font-semibold text-slate-900">Tambah Postingan</h1>
                <p class="mt-1 text-sm text-slate-600">Isi judul dan konten postingan baru.</p>
            </div>

            <!-- Form: Event submit dicegah refresh default-nya (@submit.prevent) lalu memanggil storePost() -->
            <form class="space-y-5 px-5 py-6 sm:px-7" @submit.prevent="storePost">
                <!-- Input Field: Judul Postingan -->
                <div class="space-y-2">
                    <label for="title" class="block text-sm font-medium text-slate-700">
                        Judul
                    </label>
                    <!-- Two-way binding v-model ke post.title -->
                    <input id="title"
                           v-model="post.title"
                           type="text"
                           autocomplete="off"
                           placeholder="Masukkan judul postingan"
                           :aria-invalid="Boolean(errors.title)"
                           aria-describedby="title-error"
                           class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 aria-invalid:border-red-500">
                    <!-- Pesan Error Validasi Judul -->
                    <p v-if="errors.title" id="title-error" class="text-sm text-red-600">
                        {{ errors.title }}
                    </p>
                </div>

                <!-- Input Field: Konten Postingan -->
                <div class="space-y-2">
                    <label for="content" class="block text-sm font-medium text-slate-700">
                        Konten
                    </label>
                    <!-- Two-way binding v-model ke post.content -->
                    <textarea id="content"
                              v-model="post.content"
                              rows="7"
                              placeholder="Tulis konten postingan"
                              :aria-invalid="Boolean(errors.content)"
                              aria-describedby="content-error"
                              class="block w-full resize-y rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm leading-6 text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 aria-invalid:border-red-500"></textarea>
                    <!-- Pesan Error Validasi Konten -->
                    <p v-if="errors.content" id="content-error" class="text-sm text-red-600">
                        {{ errors.content }}
                    </p>
                </div>

                <!-- Tombol Aksi Formulir (Simpan, Reset, Batal) -->
                <div class="flex flex-wrap gap-3 border-t border-slate-200 pt-5">
                    <!-- Tombol Simpan: Memicu form submission -->
                    <button type="submit"
                            class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        Simpan
                    </button>
                    <!-- Tombol Reset: Mengosongkan form -->
                    <button type="button"
                            class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2"
                            @click="resetPost">
                        Reset
                    </button>
                    <!-- Tombol Batal: Kembali ke halaman daftar postingan -->
                    <Link href="/posts"
                          class="inline-flex items-center justify-center rounded-lg px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100">
                        Batal
                    </Link>
                </div>
            </form>
        </section>
    </Layout>
</template>
