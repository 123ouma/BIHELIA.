<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Où rediriger après authentification.
     * On s'appuie sur la route /redirect-user qui fait déjà le tri admin/user.
     */
    public const HOME = '/redirect-user';

    // (Optionnel) si tu veux l’appeler depuis un contrôleur manuellement
    public static function redirectTo()
    {
        return auth()->check() && auth()->user()->is_admin
            ? '/admin/dashboard'
            : '/dashboard';
    }

    public function boot()
    {
        $this->configureRateLimiting();

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }

    protected function configureRateLimiting()
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    }
}
