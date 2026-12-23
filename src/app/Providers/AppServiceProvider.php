<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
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
        // URL の {course}・{id}・{review} には数字だけを受け付ける
        // 数字でないとき（/courses/abc など）は、データベースに問い合わせる前に 404 にする
        Route::pattern('course', '[0-9]+');
        Route::pattern('id', '[0-9]+');
        Route::pattern('review', '[0-9]+');
    }
}