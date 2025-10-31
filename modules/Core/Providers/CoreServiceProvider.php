<?php

namespace Modules\Core\Providers;

use Illuminate\Support\ServiceProvider;

class CoreServiceProvider extends ServiceProvider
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
        $migrationsPath = __DIR__ . '/../database/migrations';
        $viewsPath = __DIR__ . '/../resources/views';
        $routesPath = __DIR__ . '/../routes/web.php';

        if (is_dir($migrationsPath)) {
            $this->loadMigrationsFrom($migrationsPath);
        }

        if (is_dir($viewsPath)) {
            $this->loadViewsFrom($viewsPath, 'core');
        }

        if (file_exists($routesPath)) {
            $this->loadRoutesFrom($routesPath);
        }
    }
}
