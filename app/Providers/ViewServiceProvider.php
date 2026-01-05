<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Models\Category;
class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        View::composer('layout.header', function ($view) {

            $main_categories = Category::query()
                ->whereNull('parent_id')
                ->orderBy('sort')
                ->get();

            $view->with('main_categories', $main_categories);
        });
    }
}
