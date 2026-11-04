<?php

declare(strict_types=1);

namespace Narsil\Demo\Database\Seeders;

#region USE

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Narsil\Cms\Models\Collections\Template;
use Narsil\Cms\Models\Globals\Footer;
use Narsil\Cms\Models\Pages\Page;
use Narsil\Cms\Models\Sites\Site;
use Narsil\Demo\Database\Seeders\Pages\ImprintPageSeeder;
use Narsil\Demo\Database\Seeders\Pages\PrivacyNoticePageSeeder;

#endregion

final class FooterSeeder extends Seeder
{
    #region PUBLIC METHODS

    /**
     * @param Site $site
     * @param Template $template
     *
     * @return Footer
     */
    public function run(Site $site, Template $template): Footer
    {
        return DB::transaction(function () use ($site, $template): Footer
        {
            $footer = $this->createFooter();

            $imprint = new ImprintPageSeeder()->run($site, $template);
            $privacyNotice = new PrivacyNoticePageSeeder()->run($site, $template);

            $footer->site_pages()->syncWithoutDetaching([
                $imprint->{Page::SITE_PAGE_ID},
                $privacyNotice->{Page::SITE_PAGE_ID},
            ]);

            $this->associateFooter($site, $footer);

            return $footer;
        });
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @param Site $site
     * @param Footer $footer
     *
     * @return void
     */
    private function associateFooter(Site $site, Footer $footer): void
    {
        $site->footer()->associate($footer);

        $site->save();
    }

    /**
     * @return Footer
     */
    private function createFooter(): Footer
    {
        $footer = Footer::firstWhere(Footer::SLUG, 'main');

        if (!$footer)
        {
            $footer = Footer::factory()->create([
                Footer::SLUG => 'main',
            ]);
        }

        return $footer;
    }

    #endregion
}
