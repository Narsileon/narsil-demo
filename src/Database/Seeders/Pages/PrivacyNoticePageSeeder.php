<?php

declare(strict_types=1);

namespace Narsil\Demo\Database\Seeders\Pages;

#region USE

use Illuminate\Support\Arr;
use Narsil\Base\Enums\LocaleEnum;
use Narsil\Cms\Database\Seeders\PageSeeder;
use Narsil\Cms\Models\Collections\Template;
use Narsil\Cms\Models\Pages\Page;
use Narsil\Cms\Models\Sites\SitePage;
use Narsil\Demo\Database\Seeders\ContentElements\TextContentSeeder;
use Narsil\Demo\Database\Seeders\Templates\StandardTemplateSeeder;

#endregion

final class PrivacyNoticePageSeeder extends PageSeeder
{
    #region PROTECTED METHODS

    /**
     * {@inheritDoc}
     */
    protected function attributes(): array
    {
        return [
            Page::SHOW_IN_MENU => false,
            Page::SLUG => [
                LocaleEnum::GERMAN->value => 'datenschutzerklaerung',
                LocaleEnum::ENGLISH->value => 'privacy-notice',
                LocaleEnum::FRENCH->value => 'politique-de-confidentialite',
            ],
            Page::TITLE => [
                LocaleEnum::GERMAN->value => 'Datenschutzerklärung',
                LocaleEnum::ENGLISH->value => 'Privacy Notice',
                LocaleEnum::FRENCH->value => 'Politique de confidentialité',
            ],
        ];
    }

    /**
     * {@inheritDoc}
     */
    protected function data(SitePage $sitePage, Template $template): array
    {
        return [
            StandardTemplateSeeder::CONTENT => (new TextContentSeeder())->run(
                level: 'h1',
                text: '<p>' . Arr::join(fake()->paragraphs(10), '</p><p>') . '</p>',
                title: $this->attributes()[Page::TITLE],
            ),
        ];
    }

    #endregion
}
