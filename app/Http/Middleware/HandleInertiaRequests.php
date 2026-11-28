<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

/**
 * Middleware untuk mengonfigurasi dan membagikan data global ke seluruh halaman Inertia Vue.
 */
class HandleInertiaRequests extends Middleware
{
    /**
     * Menentukan file template root Blade yang dimuat pertama kali saat aplikasi dibuka.
     * Mengarah ke 'resources/views/app.blade.php'.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Menentukan versi aset saat ini (berguna untuk auto-refresh aset baru saat deployment).
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Mendefinisikan 'props' global yang dibagikan secara otomatis ke setiap komponen Vue.
     * Properti di sini dapat diakses langsung melalui `$page.props` di template Vue.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),

            // Membagikan informasi akun user yang sedang login saat ini
            'auth' => [
                'user' => $request->user(),
            ],

            // Membagikan pesan flash dari session (misal: "Data Berhasil Disimpan!")
            'flash' => [
                'message' => fn () => $request->session()->get('message'),
            ],
        ];
    }
}
