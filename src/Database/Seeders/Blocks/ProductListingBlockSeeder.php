<?php

declare(strict_types=1);

namespace Narsil\Demo\Database\Seeders\Blocks;

#region USE

use Illuminate\Database\Seeder;
use Narsil\Cms\Models\Collections\Block;
use Narsil\Cms\Models\Collections\BlockElement;
use Narsil\Cms\Models\Collections\Field;
use Narsil\Demo\Database\Seeders\Tables\ProductTableSeeder;
use Narsil\Pim\Http\Data\Forms\Inputs\CollectionInputData;

#endregion

final class ProductListingBlockSeeder extends Seeder
{
    #region CONSTANTS

    /**
     * @var string
     */
    public const COLLECTION = 'collection';

    #endregion

    #region PUBLIC METHODS

    /**
     * @return Block
     */
    public function run(): Block
    {
        $template = new ProductTableSeeder()->run();
        $label = ['en' => 'Collection', 'de' => 'Sammlung', 'fr' => 'Collection'];
        $block = Block::updateOrCreate(
            [Block::HANDLE => 'product_listing'],
            [Block::LABEL => $label],
        );
        $field = Field::updateOrCreate(
            [Field::HANDLE => 'product_collection'],
            [
                Field::TYPE => CollectionInputData::TYPE,
                Field::LABEL => $label,
                Field::SETTINGS => [CollectionInputData::COLLECTIONS => [$template->getKey()], CollectionInputData::MULTIPLE => false],
            ],
        );
        $block->fields()->syncWithoutDetaching([$field->getKey() => [
            BlockElement::HANDLE => self::COLLECTION,
            BlockElement::LABEL => $label,
            BlockElement::REQUIRED => true,
            BlockElement::POSITION => 0,
        ]]);

        return $block;
    }

    #endregion
}
