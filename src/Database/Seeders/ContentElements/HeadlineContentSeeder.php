<?php

declare(strict_types=1);

namespace Narsil\Demo\Database\Seeders\ContentElements;

#region USE

use Illuminate\Database\Seeder;
use Narsil\Cms\Database\Seeders\Blocks\HeadlineBlockSeeder;
use Narsil\Cms\Database\Seeders\Blocks\LayoutBlockSeeder;
use Narsil\Cms\Database\Seeders\Blocks\PaddingBlockSeeder;
use Narsil\Cms\Models\Collections\Block;
use Narsil\Cms\Models\Pages\PageNode;

#endregion

final class HeadlineContentSeeder extends Seeder
{
    #region PUBLIC METHODS

    /**
     * @return array<int,array<string,mixed>>
     */
    public function run(): array
    {
        $block = new HeadlineBlockSeeder()->run();
        $nodes = [];

        foreach (range(1, 6) as $level)
        {
            foreach (range(1, 6) as $style)
            {
                $nodes[] = [
                    PageNode::BLOCK_ID => $block->{Block::ID},
                    PageNode::RELATION_CHILDREN => [
                        LayoutBlockSeeder::HANDLE => [
                            LayoutBlockSeeder::PADDING => [
                                PaddingBlockSeeder::BOTTOM => 'sm',
                                PaddingBlockSeeder::TOP => $style === 1 ? 'sm' : 'none',
                            ],
                            LayoutBlockSeeder::SIZE => 'sm',
                        ],
                        HeadlineBlockSeeder::LEVEL => "h{$level}",
                        HeadlineBlockSeeder::STYLE => "h{$style}",
                        HeadlineBlockSeeder::SUBTITLE => fake()->sentence(),
                        HeadlineBlockSeeder::TITLE => "Heading level h{$level}, style h{$style}",
                    ],
                ];
            }
        }

        return $nodes;
    }

    #endregion
}
