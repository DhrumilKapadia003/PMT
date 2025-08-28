<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;
use App\Models\ProfileSetting;

class ProfileSettingServiceProvider extends ServiceProvider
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
        if (Auth::check()) {
            $profileSetting = ProfileSetting::where('admin_id', Auth::id())->first();
            if ($profileSetting) {
                config([
                    'app.date_format' => $profileSetting->date_format,
                    'app.time_format' => $profileSetting->time_format,
                    'app.time_zone'   => $profileSetting->time_zone,
                ]);
                date_default_timezone_set($profileSetting->time_zone ?? 'UTC');
            }
        }
    }
}
