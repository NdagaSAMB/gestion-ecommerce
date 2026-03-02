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
     * Le chemin vers la route "home" de votre application.
     * C'est ici que les utilisateurs sont redirigés après s'être connectés.
     *
     * @var string
     */
    public const HOME = '/dashboard';

    /**
     * Définissez vos liaisons de modèle, filtres de route, etc.
     */
    public function boot(): void
    {
        $this->configureRateLimiting();

        $this->routes(function () {
            // Chargement des routes API (avec le préfixe 'api' et le middleware 'api')
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            // Chargement des routes Web (avec le middleware 'web')
            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }

    /**
     * Configurer les limiteurs de débit (Rate Limiters) pour l'application.
     */
    protected function configureRateLimiting(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    }
}
