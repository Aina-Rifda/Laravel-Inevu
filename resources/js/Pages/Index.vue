<script setup>
/**
 * Komponen Halaman Index Alternatif (Berbasis Bootstrap/CSS Sederhana)
 * Digunakan sebagai referensi tampilan tabel postingan dasar.
 */

// Mengimpor layout pembungkus aplikasi
import Layout from '../Layouts/App.vue';
// Mengimpor helper Inertia untuk link navigasi dan router
import { Link, router } from '@inertiajs/vue3';

// Menerima data array postingan dari controller
defineProps({
    posts: Array,
});

/**
 * Menghapus data postingan dengan konfirmasi
 *
 * @param {number|string} id - ID data yang akan dihapus
 */
function deletePost(id) {     
    // Mengirim request DELETE ke backend
    router.delete(`/posts/${id}`);
}
</script>

<template>
    <Layout>
        <div class="mt-5">
            <!-- Alert Notifikasi Sukses dari session flash -->
            <div v-if="$page.props.flash?.message" class="alert alert-success" role="alert">
                {{ $page.props.flash.message }}
            </div>

            <!-- Tombol Tambah Data -->
            <div class="mb-3">
                <Link href="/posts/create" class="btn btn-md btn-primary">TAMBAH DATA</Link>
            </div>

            <!-- Tabel Data Postingan -->
            <div class="card border-0 rounded shadow-sm">
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">TITLE</th>
                                <th scope="col">CONTENT</th>
                                <th scope="col">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Perulangan baris postingan -->
                            <tr v-for="post in posts" :key="post.id">
                                <td>{{ post.title }}</td>
                                <td>{{ post.content }}</td>
                                <td class="text-center">
                                    <!-- Tombol Edit Data -->
                                    <Link :href="`/posts/${post.id}/edit`" class="btn btn-sm btn-primary me-2">EDIT</Link>
                                    <!-- Tombol Hapus Data -->
                                    <button @click.prevent="deletePost(`${post.id}`)" class="btn btn-sm btn-danger">DELETE</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </Layout>
</template>
