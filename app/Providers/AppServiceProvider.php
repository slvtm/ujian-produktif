<?php

namespace App\Providers;

use App\Models\Notifikasi;
use Illuminate\Support\Facades\Schema;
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
        View::composer('layouts.admin', function ($view) {
            if (Schema::hasTable('notifikasis')) {
                $view->with('notifs', Notifikasi::latest()->take(10)->get());
                $view->with('notifCount', Notifikasi::where('is_read', false)->count());
            } else {
                $view->with('notifs', collect());
                $view->with('notifCount', 0);
            }
        });
    }
}