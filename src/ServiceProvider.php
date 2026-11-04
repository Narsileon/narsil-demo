<?php

declare(strict_types=1);

namespace Narsil\Demo;

#region USE

use Illuminate\Support\ServiceProvider as BaseServiceProvider;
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
        $this->commands([
            SeedContentElementsCommand::class,
            SeedDemoCommand::class,
        ]);
    }

    #endregion
}
