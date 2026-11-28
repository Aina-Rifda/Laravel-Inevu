/**
 * File Entry Point Aplikasi Frontend (Vue 3 + Inertia.js + Vite)
 * Menginisialisasi aplikasi Inertia, me-mount ke elemen HTML,
 * serta mengonfigurasi Ziggy (pembantu rute named Laravel di JavaScript).
 */

// Mengimpor file stylesheet CSS utama (Tailwind CSS)
import '../css/app.css';
// Mengimpor konfigurasi bootstrap frontend (seperti Axios)
import './bootstrap';

// Mengimpor fungsi inisialisasi aplikasi dari adapter Inertia Vue 3
import { createInertiaApp } from '@inertiajs/vue3';
// Helper untuk me-resolve komponen halaman Vue secara dinamis berdasarkan path
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
// Mengimpor fungsi pembangun aplikasi Vue 3
import { createApp, h } from 'vue';
// Mengimpor ZiggyVue agar helper route() dapat dipanggil langsung di komponen Vue
import { ZiggyVue } from '../../vendor/tightenco/ziggy';

// Mengambil nama aplikasi dari environment variable atau fallback ke 'Laravel'
const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

// Menginisialisasi aplikasi Inertia.js
createInertiaApp({
    // Menentukan format judul halaman pada tab browser (contoh: "Daftar Postingan - Laravel")
    title: (title) => `${title} - ${appName}`,

    // Mencari dan memuat file komponen Vue berdasarkan nama yang diberikan oleh controller Inertia::render()
    resolve: (name) =>
        resolvePageComponent(
            `./Pages/${name}.vue`,
            import.meta.glob('./Pages/**/*.vue'),
        ),

    // Fungsi setup untuk merender root app Vue dan memasang plugin tambahan
    setup({ el, App, props, plugin }) {
        return createApp({ render: () => h(App, props) })
            .use(plugin)       // Memasang plugin Inertia.js
            .use(ZiggyVue)     // Memasang plugin Ziggy untuk named routes
            .mount(el);        // Me-mount aplikasi ke elemen DOM dengan id 'app'
    },

    // Menentukan warna progress bar saat perpindahan halaman
    progress: {
        color: '#4B5563',
    },
});
