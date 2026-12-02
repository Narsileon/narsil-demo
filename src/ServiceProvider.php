<?php

declare(strict_types=1);

namespace Narsil\Demo;

#region USE

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider as BaseServiceProvider;
use Narsil\Base\Narsil;
use Narsil\Demo\Console\Commands\SeedContentElementsCommand;
use Narsil\Demo\Console\Commands\SeedDemoCommand;

#endregion

final class ServiceProvider extends BaseServiceProvider
{
    #region PUBLIC METHODS

    /**
     * @return void
     */
    public function boot(): void
    {
        $this->app->make(Narsil::class)
            ->contentComponent('product_listing', 'narsil-demo::contents.product-listing.product-listing-root');

        $this->loadTranslationsFrom(__DIR__ . '/../lang', 'narsil-demo');

        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'narsil-demo');
        Blade::componentNamespace('Narsil\\Demo\\View\\Components', 'narsil-demo');

        $this->commands([
            SeedContentElementsCommand::class,
            SeedDemoCommand::class,
        ]);
    }

    #endregion
}
