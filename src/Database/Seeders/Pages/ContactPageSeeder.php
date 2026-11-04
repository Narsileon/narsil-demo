<?php

declare(strict_types=1);

namespace Narsil\Demo\Database\Seeders\Pages;

#region USE

use Narsil\Cms\Database\Seeders\Blocks\LayoutBlockSeeder;
use Narsil\Cms\Database\Seeders\Blocks\PaddingBlockSeeder;
use Narsil\Cms\Database\Seeders\PageSeeder;
use Narsil\Cms\Form\Database\Seeders\Blocks\FormBlockSeeder;
use Narsil\Cms\Form\Models\Form;
use Narsil\Cms\Models\Collections\Block;
use Narsil\Cms\Models\Collections\Template;
use Narsil\Cms\Models\Pages\Page;
use Narsil\Cms\Models\Pages\PageNode;
use Narsil\Cms\Models\Sites\SitePage;
use Narsil\Demo\Database\Seeders\Forms\ContactFormSeeder;
use Narsil\Demo\Database\Seeders\Templates\StandardTemplateSeeder;

#endregion

final class ContactPageSeeder extends PageSeeder
{
    #region PROTECTED METHODS

    /**
     * {@inheritDoc}
     */
    protected function attributes(): array
    {
        return [
            Page::SHOW_IN_MENU => true,
            Page::SLUG => 'contact',
            Page::TITLE => 'Contact',
        ];
    }

    /**
     * {@inheritDoc}
     */
    protected function data(SitePage $sitePage, Template $template): array
    {
        $contactForm = new ContactFormSeeder()->run();
        $formBlock = new FormBlockSeeder()->run();

        return [
            StandardTemplateSeeder::CONTENT => [[
                PageNode::BLOCK_ID => $formBlock->{Block::ID},
                PageNode::RELATION_CHILDREN => [
                    FormBlockSeeder::LAYOUT => [
                        LayoutBlockSeeder::SIZE => 'sm',
                        LayoutBlockSeeder::PADDING => [
                            PaddingBlockSeeder::TOP => 'md',
                            PaddingBlockSeeder::BOTTOM => 'md',
                        ],
                    ],
                    FormBlockSeeder::FORM => $contactForm->{Form::ATTRIBUTE_IDENTIFIER},
                ],
            ]],
        ];
    }

    #endregion
}
