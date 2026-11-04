<?php

declare(strict_types=1);

namespace Narsil\Demo\Console\Commands;

#region USE

use Illuminate\Console\Command;
use Narsil\Cms\Jobs\SitemapJob;
use Narsil\Cms\Models\Sites\Site;
use Narsil\Demo\Database\Seeders\ContentElements\ContentElementSeeder;
use Narsil\Demo\Database\Seeders\Templates\StandardTemplateSeeder;

#endregion

final class SeedContentElementsCommand extends Command
{
    #region PROPERTIES

    /**
     * {@inheritDoc}
     */
    protected $description = 'Seed unpublished content element example pages for a site.';

    /**
     * {@inheritDoc}
     */
    protected $signature = 'narsil:seed-content-elements {--site= : The existing site ID}';

    #endregion

    #region PUBLIC METHODS

    /**
     * @return int
     */
    public function handle(): int
    {
        $siteId = $this->option('site');
        $status = self::FAILURE;

        if (!is_string($siteId) || !ctype_digit($siteId))
        {
            $this->error('Provide a numeric site ID with --site=.');
        }
        else
        {
            $site = Site::query()
                ->find($siteId);

            if ($site)
            {
                $template = new StandardTemplateSeeder()->run();

                new ContentElementSeeder()->run($site, $template, false);
                SitemapJob::dispatchSync($site);

                $this->info('Unpublished content element examples seeded and sitemap rebuilt.');
                $status = self::SUCCESS;
            }
            else
            {
                $this->error('The requested site does not exist.');
            }
        }

        return $status;
    }

    #endregion
}
