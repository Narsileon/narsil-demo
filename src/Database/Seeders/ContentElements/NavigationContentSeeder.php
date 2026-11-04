<?php

declare(strict_types=1);

namespace Narsil\Demo\Database\Seeders\ContentElements;

#region USE

use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Narsil\Cms\Database\Seeders\Blocks\NavigationBlockSeeder;
use Narsil\Cms\Models\Collections\Block;
use Narsil\Cms\Models\Pages\PageNode;
use Narsil\Cms\Models\Sites\SitePage;

#endregion

final class NavigationContentSeeder extends Seeder
{
    #region PUBLIC METHODS

    /**
     * @param array<int,SitePage|int> $pages
     *
     * @return array<string,mixed>
     */
    public function run(array $pages = []): array
    {
        $block = new NavigationBlockSeeder()->run();

        return [
            PageNode::BLOCK_ID => $block->{Block::ID},
            PageNode::RELATION_CHILDREN => [
                NavigationBlockSeeder::PAGES => Collection::make($pages)->map(function (SitePage|int $page): array
                {
                    $id = $page;

                    if ($page instanceof SitePage)
                    {
                        $id = $page->getKey();
                    }

                    return [NavigationBlockSeeder::PAGE => SitePage::TABLE . '-' . $id];
                })->all(),
            ],
        ];
    }

    #endregion
}
