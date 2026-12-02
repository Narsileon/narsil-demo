<?php

declare(strict_types=1);

namespace Narsil\Demo\Database\Seeders\Tables;

#region USE

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Narsil\Base\Http\Data\Forms\Inputs\NumberInputData;
use Narsil\Base\Http\Data\Forms\Inputs\TextareaInputData;
use Narsil\Demo\Database\Seeders\AttributeGroups\ProductDetailsAttributeGroupSeeder;
use Narsil\Pim\Models\Collections\Attribute;
use Narsil\Pim\Models\Collections\AttributeGroup;
use Narsil\Pim\Models\Collections\Table;
use Narsil\Pim\Models\Collections\TableTab;
use Narsil\Pim\Models\Collections\TableTabElement;

#endregion

final class ProductTableSeeder extends Seeder
{
    #region CONSTANTS

    /**
     * @var string
     */
    public const DETAILS = 'details';

    #endregion

    #region PUBLIC METHODS

    /**
     * @return Table
     */
    public function run(): Table
    {
        $pimTable = Table::firstOrCreate(
            [Table::HANDLE => 'product'],
            [
                Table::SINGULAR => ['en' => 'Product', 'de' => 'Produkt', 'fr' => 'Produit'],
                Table::PLURAL => ['en' => 'Products', 'de' => 'Produkte', 'fr' => 'Produits'],
            ],
        );
        $tab = $pimTable->tabs()->firstOrCreate(
            [TableTab::HANDLE => 'content'],
            [TableTab::LABEL => ['en' => 'Content', 'de' => 'Inhalt', 'fr' => 'Contenu']],
        );
        $position = 0;

        foreach (['summary' => TextareaInputData::TYPE, 'description' => TextareaInputData::TYPE, 'price' => NumberInputData::TYPE] as $handle => $type)
        {
            $attribute = Attribute::firstOrCreate(
                [Attribute::HANDLE => 'product_' . $handle],
                [
                    Attribute::TYPE => $type,
                    Attribute::LABEL => Str::ucfirst($handle),
                    Attribute::SETTINGS => $this->settings($type),
                ],
            );
            $tab->attributes()->syncWithoutDetaching([$attribute->getKey() => [
                TableTabElement::HANDLE => $handle,
                TableTabElement::LABEL => Str::ucfirst($handle),
                TableTabElement::TRANSLATABLE => $handle !== 'price',
                TableTabElement::REQUIRED => true,
                TableTabElement::POSITION => $position++,
            ]]);
        }

        $details = new ProductDetailsAttributeGroupSeeder()->run();
        $tab->attribute_groups()->syncWithoutDetaching([
            $details->getKey() => [
                TableTabElement::HANDLE => self::DETAILS,
                TableTabElement::LABEL => $details->getTranslations(AttributeGroup::LABEL),
                TableTabElement::POSITION => $position,
            ],
        ]);

        return $pimTable->fresh();
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @param string $type
     *
     * @return array
     */
    private function settings(string $type): array
    {
        $settings = [];

        if ($type === NumberInputData::TYPE)
        {
            $settings = [NumberInputData::MIN => 0, NumberInputData::STEP => 0.01];
        }

        return $settings;
    }

    #endregion
}
