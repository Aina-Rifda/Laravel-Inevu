<script setup>
/**
 * Komponen Layout Utama (App Layout)
 * Digunakan sebagai template pembungkus (wrapper) untuk seluruh halaman utama aplikasi.
 * Berisi navbar navigasi atas yang konsisten dan area slot untuk konten halaman.
 */

// Mengimpor komponen Link dari Inertia untuk navigasi antar halaman tanpa reload penuh (SPA)
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <!-- Kontainer Pembungkus Seluruh Halaman dengan background abu-abu terang -->
    <div class="min-h-screen bg-slate-100 text-slate-900">
        <!-- Header & Navigasi Atas -->
        <header class="border-b border-slate-200 bg-white">
            <nav class="mx-auto flex max-w-6xl flex-col gap-3 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <!-- Logo / Judul Brand Aplikasi -->
                <Link class="text-lg font-bold tracking-tight text-slate-900" href="/">
                    Laravel + Vue + Inertia
                </Link>

                <!-- Menu Tautan Navigasi -->
                <div class="flex flex-wrap items-center gap-5 text-sm font-medium">
                    <!-- Tautan ke Halaman Daftar Postingan -->
                    <Link class="text-indigo-600 hover:text-indigo-800" href="/posts">
                        Postingan
                    </Link>
                    <!-- Tautan Eksternal ke Ebook SantriKoding -->
                    <a class="text-slate-600 hover:text-slate-900"
                       href="https://santrikoding.com/ebook"
                       target="_blank"
                       rel="noopener noreferrer">
                        Ebook
                    </a>
                    <!-- Tautan Eksternal ke Tutorial SantriKoding -->
                    <a class="text-slate-600 hover:text-slate-900"
                       href="https://santrikoding.com/tutorial-set"
                       target="_blank"
                       rel="noopener noreferrer">
                        Tutorial
                    </a>

                    <!-- Kondisional Otentikasi: Jika pengguna BELUM login, tampilkan tombol Masuk -->
                    <Link v-if="!$page.props.auth.user"
                          :href="route('login')"
                          class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        Masuk
                    </Link>

                    <!-- Jika pengguna SUDAH login, tampilkan tombol Keluar (Logout) -->
                    <Link v-else
                          :href="route('logout')"
                          method="post"
                          as="button"
                          class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        Keluar
                    </Link>
                </div>
            </nav>
        </header>

        <!-- Area Konten Utama: Komponen anak (child pages) akan dirender di sini via <slot /> -->
        <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-10">
            <slot />
        </main>
    </div>
</template>
