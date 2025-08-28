<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\ProfileSetting;

class ProfileSettingMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): \Symfony\Component\HttpFoundation\Response  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
          if (Auth::check()) {
            $adminId = Auth::id();
            // dd($adminId);
            $profileSetting = ProfileSetting::where('admin_id', $adminId)->first();
            // dd($profileSetting);
            if ($profileSetting) {
                config([
                    'app.date_format' => $profileSetting->date_format,
                    'app.time_format' => $profileSetting->time_format,
                    'app.time_zone'   => $profileSetting->time_zone,
                ]);

                date_default_timezone_set($profileSetting->time_zone ?? 'UTC');
            }
        }
        return $next($request);
    }
}
