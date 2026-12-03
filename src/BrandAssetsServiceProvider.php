<?php

namespace Acerta\BrandAssets;

use Illuminate\Support\ServiceProvider;

class BrandAssetsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../resources/img' => public_path('vendor/acerta-brand-assets/img'),
            __DIR__.'/../resources/css' => public_path('vendor/acerta-brand-assets/css'),
        ], 'acerta-brand-assets');
    }
}
