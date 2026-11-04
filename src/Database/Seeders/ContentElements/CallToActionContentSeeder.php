<?php

declare(strict_types=1);

namespace Narsil\Demo\Database\Seeders\ContentElements;

#region USE

use Illuminate\Database\Seeder;
use Narsil\Cms\Database\Seeders\Blocks\CallToActionBlockSeeder;
use Narsil\Cms\Database\Seeders\Blocks\LayoutBlockSeeder;
use Narsil\Cms\Database\Seeders\Blocks\LinkBlockSeeder;
use Narsil\Cms\Database\Seeders\Blocks\PaddingBlockSeeder;
use Narsil\Cms\Models\Collections\Block;
use Narsil\Cms\Models\Pages\PageNode;

#endregion

final class CallToActionContentSeeder extends Seeder
{
    #region PUBLIC METHODS

    /**
     * @return array<string,mixed>
     */
    public function run(): array
    {
        $block = new CallToActionBlockSeeder()->run();

        return [
            PageNode::BLOCK_ID => $block->{Block::ID},
            PageNode::RELATION_CHILDREN => [
                CallToActionBlockSeeder::LAYOUT => [
                    LayoutBlockSeeder::SIZE => 'sm',
                    LayoutBlockSeeder::PADDING => [
                        PaddingBlockSeeder::TOP => 'none',
                        PaddingBlockSeeder::BOTTOM => 'md',
                    ],
                ],
                CallToActionBlockSeeder::LABEL => 'Explore Narsil CMS',
                CallToActionBlockSeeder::LINK => [
                    LinkBlockSeeder::TYPE => 'external',
                    LinkBlockSeeder::URL => '/narsil/cms',
                ],
            ],
        ];
    }

    #endregion
}
