<?php

namespace Aresta\BrandAssets;

use Illuminate\Support\ServiceProvider;

class BrandAssetsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../resources/img' => public_path('vendor/aresta-brand-assets/img'),
            __DIR__.'/../resources/css' => public_path('vendor/aresta-brand-assets/css'),
        ], 'aresta-brand-assets');
    }
}
