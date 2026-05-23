<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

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
    // Limita el login a 5 intentos por minuto por cada dirección IP
    RateLimiter::for('login', function (Request $request) {
        return Limit::perMinute(5)->by($request->ip())->response(function () {
            return response()->json([
                'message' => 'Demasiados intentos de inicio de sesión. Por favor, intente en un minuto.'
            ], 429);
        });
    });

    // Limita las acciones globales de la API a 60 peticiones por minuto
    RateLimiter::for('api', function (Request $request) {
        return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
    });
}
}
