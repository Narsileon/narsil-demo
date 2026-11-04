<?php

declare(strict_types=1);

namespace Narsil\Demo\Database\Seeders\ContentElements;

#region USE

use Illuminate\Database\Seeder;
use Narsil\Cms\Database\Seeders\Blocks\AccordionBlockSeeder;
use Narsil\Cms\Database\Seeders\Blocks\AccordionItemBlockSeeder;
use Narsil\Cms\Models\Collections\Block;
use Narsil\Cms\Models\Pages\PageNode;

#endregion

final class AccordionContentSeeder extends Seeder
{
    #region PUBLIC METHODS

    /**
     * @return array<string,mixed>
     */
    public function run(): array
    {
        $accordionBlock = new AccordionBlockSeeder()->run();
        $accordionItemBlock = new AccordionItemBlockSeeder()->run();

        return [
            PageNode::BLOCK_ID => $accordionBlock->{Block::ID},
            PageNode::RELATION_CHILDREN => [
                AccordionBlockSeeder::ITEMS => [
                    $this->item($accordionItemBlock, fake()->sentence(), '<p>' . fake()->paragraph(10) . '</p>'),
                    $this->item($accordionItemBlock, fake()->sentence(), '<p>' . fake()->paragraph(10) . '</p>'),
                    $this->item($accordionItemBlock, fake()->sentence(), '<p>' . fake()->paragraph(10) . '</p>'),
                ],
            ],
        ];
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @param Block $block
     * @param string $heading
     * @param string $content
     *
     * @return array
     */
    private function item(Block $block, string $heading, string $content): array
    {
        return [
            PageNode::BLOCK_ID => $block->{Block::ID},
            PageNode::RELATION_CHILDREN => [
                AccordionItemBlockSeeder::TRIGGER => $heading,
                AccordionItemBlockSeeder::CONTENT => $content,
            ],
        ];
    }

    #endregion
}
