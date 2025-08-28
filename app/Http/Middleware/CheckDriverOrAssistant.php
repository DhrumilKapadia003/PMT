<?php

namespace App\Http\Middleware;
use Illuminate\Support\Facades\Auth;

use Closure;
use Illuminate\Http\Request;
use App\Models\Driver;
use App\Models\Assistant;
use Symfony\Component\HttpFoundation\Response;

class CheckDriverOrAssistant
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    // public function handle(Request $request, Closure $next): Response
    // {
    //     dd(Auth::guard('assistant-api')->user());
    //     if (Auth::guard('driver-api')->check() || Auth::guard('assistant-api')->check()) {
    //         // dd(Auth::guard('driver-api')->check(),Auth::guard('assistant-api')->check());
    //         return $next($request);
    //     }

    //     // If the user is not authenticated as a driver or an assistant, return an unauthorized response
    //     return response()->json(['error' => 'Unauthorized'], 401);
    // }
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        $driver = Driver::where('token', $token)->first();
        $assistant = Assistant::where('token', $token)->first();

        if ($driver || $assistant) {
            return $next($request);
        }

        return response()->json(['error' => 'Unauthorized'], 401);
    }

}
