<?php

declare(strict_types=1);

namespace Narsil\Demo\Database\Seeders;

#region USE

use Illuminate\Database\Seeder;
use Narsil\Cms\Contracts\Actions\Sites\CreateSitePage;
use Narsil\Cms\Models\Pages\Page;
use Narsil\Cms\Models\Sites\Site;
use Narsil\Cms\Models\Sites\SitePage;
use Narsil\Demo\Database\Seeders\ContentElements\ContentElementSeeder;
use Narsil\Demo\Database\Seeders\Entities\ProductSeeder;
use Narsil\Demo\Database\Seeders\Pages\ContactPageSeeder;
use Narsil\Demo\Database\Seeders\Pages\HomePageSeeder;
use Narsil\Demo\Database\Seeders\Pages\ProductsPageSeeder;
use Narsil\Demo\Database\Seeders\Templates\StandardTemplateSeeder;

#endregion

final class DemoSeeder extends Seeder
{
    #region PUBLIC METHODS

    /**
     * @return Site
     */
    public function run(): Site
    {
        $site = new SiteSeeder()->run();
        $template = new StandardTemplateSeeder()->run();
        $homePage = $site->sitePages()->whereNull(SitePage::PARENT_ID)->first();
        $homePage ??= app(CreateSitePage::class)->run($site);

        new ContentElementSeeder()->run($site, $template, true);
        $contact = new ContactPageSeeder()->run($site, $template);
        $contactPage = SitePage::query()->findOrFail($contact->{Page::SITE_PAGE_ID});

        new HomePageSeeder($contactPage)->run(site: $site, sitePage: $homePage, template: $template);
        new ProductSeeder()->run();
        new ProductsPageSeeder()->run($site, $template);
        new HeaderSeeder()->run($site);
        new FooterSeeder()->run($site, $template);

        return $site;
    }

    #endregion
}
