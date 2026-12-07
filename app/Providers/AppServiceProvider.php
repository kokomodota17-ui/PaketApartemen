<?php

namespace App\Providers;

use App\Models\Paket;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($this->app->environment('production') || isset($_SERVER['VERCEL']) || isset($_ENV['VERCEL'])) {
            URL::forceScheme('https');
        }

        // Zona waktu & bahasa Indonesia
        config(['app.timezone' => 'Asia/Jakarta']);
        date_default_timezone_set('Asia/Jakarta');
        Carbon::setLocale('id');

        // Data global untuk layout: badge notifikasi & nama aplikasi/apartemen
        View::composer(['partials.topbar', 'partials.sidebar', 'partials.footer', 'layouts.auth', 'auth.login'], function ($view) {
            $view->with('jumlahBelum', auth()->check() ? Paket::belum()->count() : 0);
            $view->with('namaApartemen', Setting::get('nama_apartemen', 'Apartemen'));
        });
    }
}
