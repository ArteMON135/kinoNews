<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use App\Models\Article_categories;
use Illuminate\Pagination\Paginator; 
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
        // 3. Делимся переменной со всеми представлениями
        View::share('navCategories', Article_categories::all());
    }
}
