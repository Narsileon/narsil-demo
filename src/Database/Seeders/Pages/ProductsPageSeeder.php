<?php

declare(strict_types=1);

namespace Narsil\Demo\Database\Seeders\Pages;

#region USE

use Narsil\Cms\Database\Seeders\PageSeeder;
use Narsil\Cms\Models\Collections\Template;
use Narsil\Cms\Models\Pages\Page;
use Narsil\Cms\Models\Pages\PageNode;
use Narsil\Cms\Models\Sites\SitePage;
use Narsil\Demo\Database\Seeders\Blocks\ProductListingBlockSeeder;
use Narsil\Demo\Database\Seeders\Tables\ProductTableSeeder;
use Narsil\Demo\Database\Seeders\Templates\StandardTemplateSeeder;
use Narsil\Pim\Models\Collections\Table;

#endregion

final class ProductsPageSeeder extends PageSeeder
{
    #region PROTECTED METHODS

    /**
     * {@inheritDoc}
     */
    protected function attributes(): array
    {
        return [
            Page::TITLE => ['en' => 'Products', 'de' => 'Produkte', 'fr' => 'Produits'],
            Page::SLUG => 'products',
            Page::SHOW_IN_MENU => true,
        ];
    }

    /**
     * {@inheritDoc}
     */
    protected function data(SitePage $sitePage, Template $template): array
    {
        $block = new ProductListingBlockSeeder()->run();
        $collection = new ProductTableSeeder()->run();

        return [StandardTemplateSeeder::CONTENT => [[
            PageNode::BLOCK_ID => $block->getKey(),
            PageNode::RELATION_CHILDREN => [ProductListingBlockSeeder::COLLECTION => $collection->{Table::ATTRIBUTE_IDENTIFIER}],
        ]]];
    }

    #endregion
}
