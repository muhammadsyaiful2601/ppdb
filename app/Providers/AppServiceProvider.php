<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Pendaftaran;
use App\Policies\PendaftaranPolicy;
use Illuminate\Pagination\Paginator; // <--- 1. Tambahkan ini

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Kebijakan Pendaftaran yang sudah ada
        Gate::policy(Pendaftaran::class, PendaftaranPolicy::class);

        // <--- 2. Tambahkan ini agar pagination menggunakan Bootstrap 5
        Paginator::useBootstrapFive();
    }
}
