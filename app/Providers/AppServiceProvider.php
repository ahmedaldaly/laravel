<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Contact;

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
        View::composer('layouts.admin', function ($view) {
            $unreadCount = 0;
            $latestNotifications = [];

            try {
                $unreadCount = Contact::where('is_read', false)->count();
                $latestNotifications = Contact::where('is_read', false)
                    ->latest()
                    ->take(5)
                    ->get();
            } catch (\Exception $e) {
                // Table might not exist yet during migration
            }
            
            $view->with('unreadCount', $unreadCount)
                 ->with('latestNotifications', $latestNotifications);
        });
    }
}
