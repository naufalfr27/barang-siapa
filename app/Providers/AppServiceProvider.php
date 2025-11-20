<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        // Kita kirim variabel $globalCategories ke SEMUA view yang ada di aplikasi
        // Pake try-catch biar pas migrate awal gak error
        try {
            View::share("globalCategories", Category::all());
        } catch (\Exception $e) {
            // Do nothing (biar aman pas migrate fresh)
        }
    }
}
