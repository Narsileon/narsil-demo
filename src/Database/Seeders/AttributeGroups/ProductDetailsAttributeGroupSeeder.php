<?php

declare(strict_types=1);

namespace Narsil\Demo\Database\Seeders\AttributeGroups;

#region USE

use Illuminate\Database\Seeder;
use Narsil\Base\Http\Data\Forms\Inputs\TextInputData;
use Narsil\Pim\Models\Collections\Attribute;
use Narsil\Pim\Models\Collections\AttributeGroup;
use Narsil\Pim\Models\Collections\AttributeGroupElement;

#endregion

final class ProductDetailsAttributeGroupSeeder extends Seeder
{
    #region CONSTANTS

    /**
     * @var string
     */
    public const BRAND = 'brand';

    /**
     * @var string
     */
    public const SKU = 'sku';

    #endregion

    #region PUBLIC METHODS

    /**
     * @return AttributeGroup
     */
    public function run(): AttributeGroup
    {
        $group = AttributeGroup::firstOrCreate([AttributeGroup::HANDLE => 'product_details'], [
            AttributeGroup::COLLAPSIBLE => false,
            AttributeGroup::LABEL => ['en' => 'Product details', 'de' => 'Produktdetails', 'fr' => 'Détails du produit'],
            AttributeGroup::VIRTUAL => false,
        ]);
        $labels = [
            self::SKU => ['en' => 'SKU', 'de' => 'SKU', 'fr' => 'SKU'],
            self::BRAND => ['en' => 'Brand', 'de' => 'Marke', 'fr' => 'Marque'],
        ];

        $position = 0;

        foreach ($labels as $handle => $label)
        {
            $attribute = Attribute::firstOrCreate([Attribute::HANDLE => 'product_' . $handle], [
                Attribute::LABEL => $label,
                Attribute::TYPE => TextInputData::TYPE,
            ]);
            $group->attributes()->syncWithoutDetaching([
                $attribute->getKey() => [
                    AttributeGroupElement::HANDLE => $handle,
                    AttributeGroupElement::LABEL => $label,
                    AttributeGroupElement::POSITION => $position++,
                    AttributeGroupElement::REQUIRED => true,
                    AttributeGroupElement::TRANSLATABLE => false,
                    AttributeGroupElement::WIDTH => 50,
                ],
            ]);
        }

        return $group;
    }

    #endregion
}
