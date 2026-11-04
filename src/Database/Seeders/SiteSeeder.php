<?php

declare(strict_types=1);

namespace Narsil\Demo\Database\Seeders;

#region USE

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Config;
use Narsil\Cms\Models\Sites\Site;

#endregion

final class SiteSeeder extends Seeder
{
    #region PUBLIC METHODS

    /**
     * @return Site
     */
    public function run(): Site
    {
        $hostname = parse_url(Config::get('app.url'), PHP_URL_HOST);

        $site = Site::firstWhere(Site::HOSTNAME, $hostname);

        if (!$site)
        {
            $site = $this->createSite($hostname);
        }

        return $site;
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @param string $hostname
     *
     * @return Site
     */
    private function createSite(string $hostname): Site
    {
        $site = Site::factory()->create([
            Site::HOSTNAME => $hostname,
            Site::LABEL => 'Main',
        ]);

        return $site;
    }

    #endregion
}
