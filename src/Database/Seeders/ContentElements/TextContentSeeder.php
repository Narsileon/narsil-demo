<?php

declare(strict_types=1);

namespace Narsil\Demo\Database\Seeders\ContentElements;

#region USE

use Illuminate\Database\Seeder;
use Narsil\Cms\Database\Seeders\Blocks\HeadlineBlockSeeder;
use Narsil\Cms\Database\Seeders\Blocks\TextBlockSeeder;
use Narsil\Cms\Models\Collections\Block;
use Narsil\Cms\Models\Pages\PageNode;

#endregion

final class TextContentSeeder extends Seeder
{
    #region PUBLIC METHODS

    /**
     * @param array|string|null $title
     * @param string|null $text
     * @param string|null $level
     * @param string|null $style
     *
     * @return array<int,array<string,mixed>>
     */
    public function run(array|string|null $title = null, ?string $text = null, ?string $level = null, ?string $style = null): array
    {
        $block = new TextBlockSeeder()->run();
        $nodes = [];

        if ($title !== null || $text !== null || $level !== null || $style !== null)
        {
            $nodes[] = $this->createNode($block, $title, $text, $level, $style);
        }
        else
        {
            foreach (['left', 'center', 'right', 'justify'] as $alignment)
            {
                $nodes[] = $this->createNode(
                    block: $block,
                    title: fake()->sentence(),
                    text: '<p style="text-align: ' . $alignment . '">' . fake()->paragraph(10) . '</p>',
                );
            }
        }

        return $nodes;
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @param Block $block
     * @param array|string|null $title
     * @param string|null $text
     * @param string|null $level
     * @param string|null $style
     *
     * @return array<string,mixed>
     */
    private function createNode(Block $block, array|string|null $title = null, ?string $text = null, ?string $level = null, ?string $style = null): array
    {
        $heading = [
            HeadlineBlockSeeder::TITLE => $title ?? 'Clear, useful content',
        ];

        if ($level !== null)
        {
            $heading[HeadlineBlockSeeder::LEVEL] = $level;
        }

        if ($style !== null)
        {
            $heading[HeadlineBlockSeeder::STYLE] = $style;
        }

        return [
            PageNode::BLOCK_ID => $block->{Block::ID},
            PageNode::RELATION_CHILDREN => [
                TextBlockSeeder::HEADING => $heading,
                TextBlockSeeder::TEXT => $text ?? '<p>The Text element pairs a heading with rich text. Editors can format paragraphs, add links, and structure information without creating a custom model.</p>',
            ],
        ];
    }

    #endregion
}
