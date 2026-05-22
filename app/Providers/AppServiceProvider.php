<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\File;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->registerBladeComponents();
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->registerBladeComponents();
    }

    protected function registerBladeComponents(): void
    {
        $base = resource_path('views/admin/components');

        // Register root components (admin.card, admin.icon, etc.)
        if (File::exists($base)) {
            Blade::anonymousComponentPath($base, 'admin');

            // Auto-register nested folders (admin.form.*, admin.order.*)
            collect(File::directories($base))->each(function ($dir) {
                $segment = basename($dir);
                $namespace = 'admin.' . $segment;
                Blade::anonymousComponentPath($dir, $namespace);
            });
        }
    }
}
