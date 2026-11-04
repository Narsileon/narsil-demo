<?php

declare(strict_types=1);

namespace Narsil\Demo\Database\Seeders\ContentElements;

#region USE

use Illuminate\Database\Seeder;
use Narsil\Cms\Database\Seeders\Blocks\ButtonBlockSeeder;
use Narsil\Cms\Database\Seeders\Blocks\HeadlineBlockSeeder;
use Narsil\Cms\Database\Seeders\Blocks\HeroHeaderBlockSeeder;
use Narsil\Cms\Database\Seeders\Blocks\LayoutBlockSeeder;
use Narsil\Cms\Database\Seeders\Blocks\LinkBlockSeeder;
use Narsil\Cms\Database\Seeders\Blocks\PaddingBlockSeeder;
use Narsil\Cms\Models\Collections\Block;
use Narsil\Cms\Models\Pages\PageNode;

#endregion

final class HeroHeaderContentSeeder extends Seeder
{
    #region PUBLIC METHODS

    /**
     * @return array<string,mixed>
     */
    public function run(): array
    {
        $buttonBlock = new ButtonBlockSeeder()->run();
        $heroHeaderBlock = new HeroHeaderBlockSeeder()->run();

        return [
            PageNode::BLOCK_ID => $heroHeaderBlock->{Block::ID},
            PageNode::RELATION_CHILDREN => [
                HeroHeaderBlockSeeder::LAYOUT => [
                    LayoutBlockSeeder::SIZE => 'lg',
                    LayoutBlockSeeder::PADDING => [
                        PaddingBlockSeeder::TOP => 'md',
                        PaddingBlockSeeder::BOTTOM => 'md',
                    ],
                ],
                HeroHeaderBlockSeeder::HEADLINE => [
                    HeadlineBlockSeeder::TITLE => fake()->sentence(4),
                    HeadlineBlockSeeder::LEVEL => 'h1',
                    HeadlineBlockSeeder::STYLE => 'h1',
                ],
                HeroHeaderBlockSeeder::EXCERPT => '<p>' . fake()->paragraph() . '</p>',
                HeroHeaderBlockSeeder::BUTTONS => [[
                    PageNode::BLOCK_ID => $buttonBlock->{Block::ID},
                    PageNode::RELATION_CHILDREN => [
                        ButtonBlockSeeder::LABEL => 'Explore CMS',
                        ButtonBlockSeeder::LINK => [
                            LinkBlockSeeder::TYPE => 'external',
                            LinkBlockSeeder::URL => '/narsil/cms',
                        ],
                    ],
                ]],
            ],
        ];
    }

    #endregion
}
