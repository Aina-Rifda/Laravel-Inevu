<script setup>
/**
 * Komponen Halaman Edit Postingan
 * Menyediakan antarmuka formulir untuk memperbarui data postingan yang sudah ada.
 * Mengisi nilai awal form dari data yang dikirim oleh controller.
 */

// Mengimpor helper dari Inertia.js untuk title browser, tautan navigasi, dan router HTTP
import { Head, Link, router } from '@inertiajs/vue3';
// Mengimpor reactive dari Vue 3 untuk mengelola state form yang reaktif
import { reactive } from 'vue';
// Mengimpor komponen Layout utama aplikasi
import Layout from '../../Layouts/App.vue';

/**
 * Mendefinisikan 'props' yang diterima dari PostController::edit(Post $post):
 * - post: Objek model data postingan yang akan diedit
 * - errors: Objek pesan error jika validasi form gagal
 */
const props = defineProps({
    post: {
        type: Object,
        required: true,
    },
    errors: {
        type: Object,
        default: () => ({}),
    },
});

/**
 * Inisialisasi state form reaktif dengan nilai awal dari props data post
 */
const post = reactive({
    title: props.post.title,
    content: props.post.content,
});

/**
 * Fungsi untuk mengirim pembaruan data ke backend via HTTP PUT
 */
function updatePost() {
    // Mengirim data input yang sudah diedit ke rute /posts/{id} dengan method PUT
    router.put(`/posts/${props.post.id}`, post);
}

/**
 * Fungsi untuk mengembalikan isian form ke nilai asli sebelum diedit
 */
function resetPost() {
    post.title = props.post.title;
    post.content = props.post.content;
}
</script>

<template>
    <!-- Membungkus konten di dalam Layout utama -->
    <Layout>
        <!-- Mengatur judul tab pada peramban web -->
        <Head title="Edit Postingan" />

        <!-- Bagian Kartu Formulir Edit -->
        <section class="mx-auto max-w-3xl overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <!-- Header Kartu -->
            <div class="border-b border-slate-200 px-5 py-5 sm:px-7">
                <h1 class="text-xl font-semibold text-slate-900">Edit Postingan</h1>
                <p class="mt-1 text-sm text-slate-600">Perbarui judul atau konten postingan.</p>
            </div>

            <!-- Form: Event submit dicegah refresh default-nya (@submit.prevent) lalu memanggil updatePost() -->
            <form class="space-y-5 px-5 py-6 sm:px-7" @submit.prevent="updatePost">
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

                <!-- Tombol Aksi Formulir (Simpan Perubahan, Reset, Batal) -->
                <div class="flex flex-wrap gap-3 border-t border-slate-200 pt-5">
                    <!-- Tombol Submit Perubahan -->
                    <button type="submit"
                            class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        Simpan Perubahan
                    </button>
                    <!-- Tombol Reset ke data awal -->
                    <button type="button"
                            class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2"
                            @click="resetPost">
                        Reset
                    </button>
                    <!-- Tombol Batal kembali ke tabel posts -->
                    <Link href="/posts"
                          class="inline-flex items-center justify-center rounded-lg px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100">
                        Batal
                    </Link>
                </div>
            </form>
        </section>
    </Layout>
</template>
