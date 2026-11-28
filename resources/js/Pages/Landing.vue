<script setup>
/**
 * Komponen Halaman Beranda (Landing Page)
 * Halaman awal yang dilihat pengunjung saat membuka web.
 * Menyediakan pengenalan aplikasi, ajakan bertindak (CTA), serta link navigasi ke Postingan, Ebook, dan Tutorial.
 */

// Mengimpor helper Inertia untuk judul tab browser dan navigasi tautan SPA
import { Head, Link } from '@inertiajs/vue3';
// Mengimpor komponen Layout utama
import Layout from '../Layouts/App.vue';
</script>

<template>
    <!-- Membungkus seluruh tampilan di dalam Layout utama -->
    <Layout>
        <!-- Judul pada tab peramban web -->
        <Head title="Beranda" />

        <div class="flex flex-col gap-16">
            <!-- SECTION 1: Hero Banner (Bagian Pembuka / Sambutan Utama) -->
            <section class="relative isolate overflow-hidden rounded-3xl bg-slate-950 px-6 py-12 text-white shadow-xl sm:px-10 sm:py-16 lg:px-14 lg:py-20">
                <!-- Elemen dekoratif latar belakang (efek gradien blur warna-warni) -->
                <div aria-hidden="true" class="absolute inset-0 -z-10 overflow-hidden">
                    <div class="absolute -right-20 -top-24 size-80 rounded-full bg-indigo-500/25 blur-3xl"></div>
                    <div class="absolute -bottom-28 left-1/3 size-80 rounded-full bg-cyan-400/15 blur-3xl"></div>
                </div>

                <div class="grid gap-12 lg:grid-cols-[1.1fr_0.9fr] lg:items-center">
                    <!-- Sisi Kiri: Teks Pengantar & Tombol Aksi -->
                    <div class="flex flex-col items-start gap-6">
                        <!-- Badge Label -->
                        <span class="rounded-full border border-white/15 bg-white/10 px-4 py-2 text-sm font-medium text-indigo-100">
                            Ruang untuk belajar dan berbagi
                        </span>

                        <!-- Judul Besar Hero -->
                        <h1 class="max-w-2xl text-4xl font-semibold leading-tight tracking-tight sm:text-5xl lg:text-6xl">
                            Temukan inspirasi.
                            <span class="text-indigo-300">Bagikan ceritamu.</span>
                        </h1>

                        <!-- Deskripsi Singkat Web -->
                        <p class="max-w-xl text-base leading-7 text-slate-300 sm:text-lg">
                            Baca postingan, jelajahi ebook, dan ikuti tutorial untuk menemukan ide baru. Punya cerita sendiri? Masuk dan mulai menulis.
                        </p>

                        <!-- Tombol Ajakan Bertindak (CTA Buttons) -->
                        <div class="flex flex-wrap gap-3">
                            <!-- Link ke Halaman Daftar Postingan -->
                            <Link href="/posts" class="inline-flex items-center justify-center rounded-xl bg-white px-5 py-3 text-sm font-semibold text-slate-950 transition hover:bg-indigo-50 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-slate-950">
                                Jelajahi Postingan
                            </Link>

                            <!-- Kondisional Auth: Jika sudah login tampilkan "Tulis Postingan", jika belum tampilkan "Buat Akun" & "Masuk" -->
                            <Link v-if="$page.props.auth.user" href="/posts/create" class="inline-flex items-center justify-center rounded-xl border border-white/25 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-white">
                                Tulis Postingan
                            </Link>
                            <template v-else>
                                <Link :href="route('register')" class="inline-flex items-center justify-center rounded-xl border border-white/25 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-white">
                                    Buat Akun
                                </Link>
                                <Link :href="route('login')" class="inline-flex items-center justify-center rounded-xl px-5 py-3 text-sm font-semibold text-indigo-200 transition hover:bg-white/10 hover:text-white focus:outline-none focus:ring-2 focus:ring-white">
                                    Masuk
                                </Link>
                            </template>
                        </div>
                    </div>

                    <!-- Sisi Kanan: Kartu Info Panduan Singkat -->
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl backdrop-blur sm:p-8">
                        <div class="flex items-center justify-between gap-4 border-b border-white/10 pb-5">
                            <div class="flex flex-col gap-1">
                                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-indigo-200">Mulai dari sini</p>
                                <h2 class="text-xl font-semibold text-white">Satu ruang, banyak ide.</h2>
                            </div>
                            <span class="flex size-11 shrink-0 items-center justify-center rounded-2xl bg-indigo-400/15 text-sm font-semibold text-indigo-200">01</span>
                        </div>

                        <!-- Daftar Langkah-langkah -->
                        <div class="flex flex-col gap-5 pt-6">
                            <div class="flex gap-4">
                                <span class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-white/10 text-xs font-semibold text-slate-200">01</span>
                                <div class="flex flex-col gap-1">
                                    <h3 class="font-medium text-white">Baca hal baru</h3>
                                    <p class="text-sm leading-6 text-slate-400">Temukan sudut pandang dan pengalaman dari berbagai postingan.</p>
                                </div>
                            </div>
                            <div class="flex gap-4">
                                <span class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-white/10 text-xs font-semibold text-slate-200">02</span>
                                <div class="flex flex-col gap-1">
                                    <h3 class="font-medium text-white">Belajar dengan praktis</h3>
                                    <p class="text-sm leading-6 text-slate-400">Jelajahi ebook dan tutorial untuk menambah wawasan.</p>
                                </div>
                            </div>
                            <div class="flex gap-4">
                                <span class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-white/10 text-xs font-semibold text-slate-200">03</span>
                                <div class="flex flex-col gap-1">
                                    <h3 class="font-medium text-white">Bagikan ceritamu</h3>
                                    <p class="text-sm leading-6 text-slate-400">Login untuk membuat dan mengelola postinganmu sendiri.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- SECTION 2: Bagian Kartu Fitur (Postingan, Ebook, Tutorial) -->
            <section class="flex flex-col gap-6">
                <div class="flex flex-col gap-3">
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-indigo-600">Jelajahi</p>
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                        <h2 class="max-w-2xl text-2xl font-semibold tracking-tight text-slate-900 sm:text-3xl">
                            Temukan bacaan yang cocok untukmu.
                        </h2>
                        <p class="max-w-xl text-sm leading-6 text-slate-600">
                            Pilih topik, dapatkan inspirasi, lalu bagikan ide yang kamu temukan.
                        </p>
                    </div>
                </div>

                <!-- Grid 3 Kolom untuk Fitur Pilihan -->
                <div class="grid gap-4 md:grid-cols-3">
                    <!-- Kartu 1: Postingan Komunitas -->
                    <article class="flex flex-col gap-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <span class="flex size-11 items-center justify-center rounded-xl bg-indigo-50 text-sm font-semibold text-indigo-700">01</span>
                        <div class="flex flex-1 flex-col gap-2">
                            <h3 class="text-lg font-semibold text-slate-900">Postingan</h3>
                            <p class="text-sm leading-6 text-slate-600">Baca cerita dan ide dari komunitas, atau login untuk mulai menulis.</p>
                        </div>
                        <Link href="/posts" class="text-sm font-semibold text-indigo-700 hover:text-indigo-900">
                            Lihat Postingan
                        </Link>
                    </article>

                    <!-- Kartu 2: Ebook SantriKoding -->
                    <article class="flex flex-col gap-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <span class="flex size-11 items-center justify-center rounded-xl bg-cyan-50 text-sm font-semibold text-cyan-700">02</span>
                        <div class="flex flex-1 flex-col gap-2">
                            <h3 class="text-lg font-semibold text-slate-900">Ebook</h3>
                            <p class="text-sm leading-6 text-slate-600">Baca materi pilihan untuk memperdalam pengetahuanmu.</p>
                        </div>
                        <a href="https://santrikoding.com/ebook" target="_blank" rel="noopener noreferrer" class="text-sm font-semibold text-cyan-700 hover:text-cyan-900">
                            Jelajahi Ebook
                        </a>
                    </article>

                    <!-- Kartu 3: Tutorial Praktis -->
                    <article class="flex flex-col gap-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <span class="flex size-11 items-center justify-center rounded-xl bg-violet-50 text-sm font-semibold text-violet-700">03</span>
                        <div class="flex flex-1 flex-col gap-2">
                            <h3 class="text-lg font-semibold text-slate-900">Tutorial</h3>
                            <p class="text-sm leading-6 text-slate-600">Ikuti panduan langkah demi langkah untuk belajar sambil praktik.</p>
                        </div>
                        <a href="https://santrikoding.com/tutorial-set" target="_blank" rel="noopener noreferrer" class="text-sm font-semibold text-violet-700 hover:text-violet-900">
                            Lihat Tutorial
                        </a>
                    </article>
                </div>
            </section>
        </div>
    </Layout>
</template>
