<?php

declare(strict_types=1);

namespace Narsil\Demo\Database\Seeders\ContentElements;

#region USE

use Illuminate\Database\Seeder;
use Narsil\Cms\Models\Collections\Template;
use Narsil\Cms\Models\Pages\Page;
use Narsil\Cms\Models\Sites\Site;
use Narsil\Cms\Models\Sites\SitePage;

#endregion

final class ContentElementSeeder extends Seeder
{
    #region PUBLIC METHODS

    /**
     * @param Site $site
     * @param Template $template
     * @param bool $publish
     *
     * @return SitePage
     */
    public function run(Site $site, Template $template, bool $publish): SitePage
    {
        $root = $site
            ->sitePages()
            ->whereNull(SitePage::PARENT_ID)
            ->firstOrFail();

        $catalogue = new ContentElementPageSeeder(
            slug: 'content-elements',
            title: 'Content elements',
            nodes: [],
            parentId: $root->getKey(),
        )->run($site, $template, $publish);
        $cataloguePage = SitePage::query()
            ->findOrFail($catalogue->{Page::SITE_PAGE_ID});

        foreach ($this->examples() as [$slug, $title, $nodes])
        {
            new ContentElementPageSeeder(
                slug: $slug,
                title: $title,
                nodes: $nodes,
                parentId: $cataloguePage->getKey(),
            )->run($site, $template, $publish);
        }

        $pages = $site->sitePages()
            ->where(SitePage::PARENT_ID, $cataloguePage->getKey())
            ->orderBy(SitePage::ID)
            ->get();

        new ContentElementPageSeeder(
            slug: 'content-elements',
            title: 'Content elements',
            nodes: [(new NavigationContentSeeder())->run($pages->all())],
            parentId: $root->getKey(),
        )->run($site, $template, $publish);

        return $cataloguePage->refresh();
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @return array<int,array{string,string,array<string,mixed>|array<int,array<string,mixed>>}>
     */
    private function examples(): array
    {
        return [
            ['accordion', 'Accordion', (new AccordionContentSeeder())->run()],
            ['call-to-action', 'Call to Action', (new CallToActionContentSeeder())->run()],
            ['hero-header', 'Hero Header', (new HeroHeaderContentSeeder())->run()],
            ['headline', 'Headline', (new HeadlineContentSeeder())->run()],
            ['media', 'Media', (new MediaContentSeeder())->run()],
            ['text', 'Text', (new TextContentSeeder())->run()],
            ['text-media', 'Text Media', (new TextMediaContentSeeder())->run()],
            ['form', 'Form', (new FormContentSeeder())->run()],
        ];
    }

    #endregion
}
