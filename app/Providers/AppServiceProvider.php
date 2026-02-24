<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
        // Tempat binding service container, repository, atau helper class lainnya
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        /**
         * Fix untuk error:
         * "Specified key was too long; max key length is 1000 bytes"
         * biasanya terjadi di MySQL versi lama.
         */
        Schema::defaultStringLength(191);

        /**
         * Gunakan pagination Bootstrap 5
         * agar `$courses->links()` memunculkan
         * tombol « Previous | Next » otomatis.
         */
        Paginator::useBootstrapFive();

        // Kalau kamu ingin Bootstrap 4, tinggal ganti:
        // Paginator::useBootstrapFour();
    }
}
