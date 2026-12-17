<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Post;
use App\Observers\PostObserver;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();
        Post::observe(PostObserver::class);

        // Kategori dipakai dropdown DAN card unggulan: hapus dua key
        $forgetCategory = function () {
            Cache::forget('portfolio.categories');
            Cache::forget('portfolio.featured');
        };

        Category::saved($forgetCategory);
        Category::deleted($forgetCategory);

        RateLimiter::for('portfolio-api', fn (Request $r) =>
            Limit::perMinute(60)->by($r->ip()));

        RateLimiter::for('contact', fn (Request $r) =>
            Limit::perMinute(3)->by($r->ip()));
    }
}