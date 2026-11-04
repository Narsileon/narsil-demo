<?php

declare(strict_types=1);

namespace Narsil\Demo\Console\Commands;

#region USE

use Illuminate\Console\Command;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Narsil\Cms\Jobs\SitemapJob;
use Narsil\Demo\Database\Seeders\DemoSeeder;

#endregion

final class SeedDemoCommand extends Command
{
    #region CONSTANTS

    /**
     * The CMS database schema.
     *
     * @var string
     */
    private const CMS_SCHEMA = 'cms';

    /**
     * The migration ledger table.
     *
     * @var string
     */
    private const MIGRATIONS_TABLE = 'public.migrations';

    #endregion

    #region PROPERTIES

    /**
     * {@inheritDoc}
     */
    protected $description = 'Rebuild the local CMS schema and seed demo content.';

    /**
     * {@inheritDoc}
     */
    protected $signature = 'narsil:demo';

    #endregion

    #region PUBLIC METHODS

    /**
     * @return int
     */
    public function handle(): int
    {
        $status = self::SUCCESS;

        if (!App::environment('local'))
        {
            $this->error('Demo seeding is only available in the local environment.');
            $status = self::FAILURE;
        }
        elseif (DB::connection()->getDriverName() !== 'pgsql')
        {
            $this->error('Demo seeding requires PostgreSQL.');
            $status = self::FAILURE;
        }
        elseif (!$this->input->isInteractive())
        {
            $this->warn('This command drops and recreates the cms schema and resets the public.migrations ledger.');
            $this->error('Interactive confirmation is required.');
            $status = self::FAILURE;
        }
        else
        {
            $this->warn('This command drops and recreates the cms schema and resets the public.migrations ledger.');
            $this->line('Tables and data outside the cms schema will be left untouched.');

            if ($this->confirm('Continue with the local CMS demo rebuild?', false))
            {
                $status = $this->seedDemo();
            }
            else
            {
                $this->info('Demo seeding cancelled.');
            }
        }

        return $status;
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @return int
     */
    private function seedDemo(): int
    {
        DB::statement('DROP SCHEMA IF EXISTS ' . self::CMS_SCHEMA . ' CASCADE');
        DB::statement('CREATE SCHEMA ' . self::CMS_SCHEMA);
        DB::statement('DROP TABLE IF EXISTS ' . self::MIGRATIONS_TABLE);

        $status = Artisan::call('migrate');
        $this->output->write(Artisan::output());

        if ($status === self::SUCCESS)
        {
            $site = new DemoSeeder()->run();
            SitemapJob::dispatchSync($site);
            $this->info('CMS demo seeded and sitemap rebuilt.');
        }

        return $status;
    }

    #endregion
}
