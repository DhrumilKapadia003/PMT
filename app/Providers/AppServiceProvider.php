<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\ProfileSetting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;

/**
 * Application Service Provider
 * 
 * This provider handles application-wide service registration
 * and bootstrapping, including view composers and global settings.
 * 
 * @package App\Providers
 * @author PMT Development Team
 * @version 1.0
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services
     * 
     * @return void
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services
     * 
     * Sets up view composers to share application settings
     * across all views including date format, time format, and timezone.
     * 
     * @return void
     */
    public function boot(): void
    {
        View::composer('*', function ($view) {
            $adminId = Auth::id();
            // dd($adminId);
            if ($adminId) {
                $appSettings = ProfileSetting::where('admin_id', $adminId)->first();
            }

            if (empty($appSettings)) {
                $appSettings = [
                    'date_format' => 'DD/MM/YYYY',
                    'time_format' => 'HH:mm:ss',
                    'time_zone'   => 'UTC'
                ];
            }

            $view->with('appSettings', $appSettings);

            // \Log::info('App Settings Loaded for Admin ID: ' . ($adminId ?? 'Guest'), (array) $appSettings); // Debug log
        });
    }
}
