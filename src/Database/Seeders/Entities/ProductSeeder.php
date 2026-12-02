<?php

declare(strict_types=1);

namespace Narsil\Demo\Database\Seeders\Entities;

#region USE

use Illuminate\Database\Seeder;
use Narsil\Demo\Database\Seeders\AttributeGroups\ProductDetailsAttributeGroupSeeder;
use Narsil\Demo\Database\Seeders\Tables\ProductTableSeeder;
use Narsil\Pim\Models\Entities\Entity;
use Narsil\Pim\Models\Entities\EntityRevision;
use Narsil\Pim\Services\Entities\EntityService;

#endregion

final class ProductSeeder extends Seeder
{
    #region PUBLIC METHODS

    /**
     * @return void
     */
    public function run(): void
    {
        $pimTable = new ProductTableSeeder()->run();
        $service = app(EntityService::class);

        foreach ($this->products() as $product)
        {
            $attributes = [
                EntityRevision::TITLE => $product['title'],
                EntityRevision::CONTENT => [
                    'summary' => $product['summary'],
                    'description' => [
                        'en' => 'Designed for everyday use, with durable materials and a simple, practical finish.',
                        'de' => 'Für den täglichen Gebrauch gestaltet, mit langlebigen Materialien und einer schlichten, praktischen Verarbeitung.',
                        'fr' => 'Conçu pour un usage quotidien, avec des matériaux durables et une finition simple et pratique.',
                    ],
                    'price' => $product['price'],
                    ProductTableSeeder::DETAILS => [
                        ProductDetailsAttributeGroupSeeder::SKU => $product['sku'],
                        ProductDetailsAttributeGroupSeeder::BRAND => $product['brand'],
                    ],
                ],
            ];
            $entity = Entity::query()
                ->where(Entity::TABLE_ID, $pimTable->getKey())
                ->whereHas(Entity::RELATION_REVISIONS, function ($query) use ($product): void
                {
                    $query->where(EntityRevision::TITLE . '->en', $product['title']['en']);
                })->first();

            if ($entity)
            {
                $revision = $service->save($entity, $attributes);
            }
            else
            {
                $entity = $service->create($pimTable, $attributes);
                $revision = $entity->revision();
            }

            $service->publish($entity, $revision->getKey());
        }
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @return array
     */
    private function products(): array
    {
        return [
            [
                'brand' => 'Narsil Home',
                'price' => 79.9,
                'sku' => 'NSL-0001',
                'summary' => [
                    'en' => 'A compact lamp for a focused workspace.',
                    'de' => 'Eine kompakte Lampe für konzentriertes Arbeiten.',
                    'fr' => 'Une lampe compacte pour un espace de travail agréable.',
                ],
                'title' => [
                    'en' => 'Arc desk lamp',
                    'de' => 'Arc-Schreibtischlampe',
                    'fr' => 'Lampe de bureau Arc',
                ],
            ],
            [
                'brand' => 'Narsil Home',
                'price' => 18,
                'sku' => 'NSL-0002',
                'summary' => [
                    'en' => 'A comfortable mug for your daily coffee.',
                    'de' => 'Ein angenehmer Becher für den täglichen Kaffee.',
                    'fr' => 'Une tasse confortable pour votre café quotidien.',
                ],
                'title' => [
                    'en' => 'Stoneware mug',
                    'de' => 'Steinzeugbecher',
                    'fr' => 'Tasse en grès',
                ],
            ],
            [
                'brand' => 'Narsil Everyday',
                'price' => 24,
                'sku' => 'NSL-0003',
                'summary' => [
                    'en' => 'A reusable everyday bag with room for essentials.',
                    'de' => 'Eine wiederverwendbare Tasche für alles Wichtige.',
                    'fr' => 'Un sac réutilisable pour vos essentiels.',
                ],
                'title' => [
                    'en' => 'Canvas tote',
                    'de' => 'Canvas-Tragetasche',
                    'fr' => 'Sac en toile',
                ],
            ],
            [
                'brand' => 'Narsil Studio',
                'price' => 12.5,
                'sku' => 'NSL-0004',
                'summary' => [
                    'en' => 'Keep your ideas together in a durable notebook.',
                    'de' => 'Ein robustes Notizbuch für alle Ihre Ideen.',
                    'fr' => 'Un carnet solide pour garder toutes vos idées.',
                ],
                'title' => [
                    'en' => 'Hardcover notebook',
                    'de' => 'Gebundenes Notizbuch',
                    'fr' => 'Carnet à couverture rigide',
                ],
            ],
            [
                'brand' => 'Narsil Studio',
                'price' => 39.9,
                'sku' => 'NSL-0005',
                'summary' => [
                    'en' => 'A simple wireless mouse for your desk.',
                    'de' => 'Eine einfache kabellose Maus für Ihren Schreibtisch.',
                    'fr' => 'Une souris sans fil simple pour votre bureau.',
                ],
                'title' => [
                    'en' => 'Wireless mouse',
                    'de' => 'Kabellose Maus',
                    'fr' => 'Souris sans fil',
                ],
            ],
            [
                'brand' => 'Narsil Studio',
                'price' => 49,
                'sku' => 'NSL-0006',
                'summary' => [
                    'en' => 'Raise your laptop and free up desk space.',
                    'de' => 'Mehr Platz auf dem Schreibtisch und ein erhöhter Laptop.',
                    'fr' => 'Surélevez votre ordinateur et libérez votre bureau.',
                ],
                'title' => [
                    'en' => 'Laptop stand',
                    'de' => 'Laptopständer',
                    'fr' => 'Support pour ordinateur portable',
                ],
            ],
            [
                'brand' => 'Narsil Outdoors',
                'price' => 29,
                'sku' => 'NSL-0007',
                'summary' => [
                    'en' => 'A reusable bottle for work and weekends.',
                    'de' => 'Eine wiederverwendbare Flasche für Arbeit und Freizeit.',
                    'fr' => 'Une gourde réutilisable pour le travail et les sorties.',
                ],
                'title' => [
                    'en' => 'Water bottle',
                    'de' => 'Trinkflasche',
                    'fr' => 'Gourde',
                ],
            ],
            [
                'brand' => 'Narsil Home',
                'price' => 69,
                'sku' => 'NSL-0008',
                'summary' => [
                    'en' => 'A soft throw for quieter moments at home.',
                    'de' => 'Eine weiche Decke für ruhige Momente zu Hause.',
                    'fr' => 'Un plaid doux pour vos moments de détente.',
                ],
                'title' => [
                    'en' => 'Wool throw',
                    'de' => 'Wolldecke',
                    'fr' => 'Plaid en laine',
                ],
            ],
            [
                'brand' => 'Narsil Studio',
                'price' => 32,
                'sku' => 'NSL-0009',
                'summary' => [
                    'en' => 'Keep your everyday desk accessories in order.',
                    'de' => 'Ordnung für die täglichen Schreibtischutensilien.',
                    'fr' => 'Gardez vos accessoires de bureau bien rangés.',
                ],
                'title' => [
                    'en' => 'Desk organizer',
                    'de' => 'Schreibtisch-Organizer',
                    'fr' => 'Organiseur de bureau',
                ],
            ],
        ];
    }

    #endregion
}
