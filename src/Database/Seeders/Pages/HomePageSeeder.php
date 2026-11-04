<?php

declare(strict_types=1);

namespace Narsil\Demo\Database\Seeders\Pages;

#region USE

use Narsil\Base\Enums\LocaleEnum;
use Narsil\Cms\Database\Seeders\Blocks\CallToActionBlockSeeder;
use Narsil\Cms\Database\Seeders\Blocks\LinkBlockSeeder;
use Narsil\Cms\Database\Seeders\PageSeeder;
use Narsil\Cms\Models\Collections\Template;
use Narsil\Cms\Models\Pages\Page;
use Narsil\Cms\Models\Pages\PageNode;
use Narsil\Cms\Models\Sites\SitePage;
use Narsil\Demo\Database\Seeders\ContentElements\AccordionContentSeeder;
use Narsil\Demo\Database\Seeders\ContentElements\CallToActionContentSeeder;
use Narsil\Demo\Database\Seeders\ContentElements\HeroHeaderContentSeeder;
use Narsil\Demo\Database\Seeders\Templates\StandardTemplateSeeder;

#endregion

final class HomePageSeeder extends PageSeeder
{
    #region CONSTRUCTOR

    /**
     * @param SitePage $contactPage
     *
     * @return void
     */
    public function __construct(SitePage $contactPage)
    {
        $this->contactPage = $contactPage;
    }

    #endregion

    #region PROPERTIES

    /**
     * @var SitePage
     */
    private readonly SitePage $contactPage;

    #endregion

    #region PROTECTED METHODS

    /**
     * {@inheritDoc}
     */
    protected function attributes(): array
    {
        return [
            Page::SHOW_IN_MENU => true,
            Page::SLUG => [
                LocaleEnum::ENGLISH->value => 'home',
                LocaleEnum::FRENCH->value => 'accueil',
                LocaleEnum::GERMAN->value => 'startseite',
            ],
            Page::TITLE => [
                LocaleEnum::ENGLISH->value => 'Home',
                LocaleEnum::FRENCH->value => 'Accueil',
                LocaleEnum::GERMAN->value => 'Startseite',
            ],
        ];
    }

    /**
     * {@inheritDoc}
     */
    protected function data(SitePage $sitePage, Template $template): array
    {
        return [
            StandardTemplateSeeder::CONTENT => [
                (new HeroHeaderContentSeeder())->run(),
                (new AccordionContentSeeder())->run(),
                $this->contactCallToAction(),
            ],
        ];
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @return array<string,mixed>
     */
    private function contactCallToAction(): array
    {
        $content = new CallToActionContentSeeder()->run();
        $content[PageNode::RELATION_CHILDREN][CallToActionBlockSeeder::LABEL] = 'Contact us';
        $content[PageNode::RELATION_CHILDREN][CallToActionBlockSeeder::LINK] = [
            LinkBlockSeeder::PAGE => $this->contactPage->{SitePage::ATTRIBUTE_IDENTIFIER},
            LinkBlockSeeder::TYPE => 'internal',
        ];

        return $content;
    }

    #endregion
}
