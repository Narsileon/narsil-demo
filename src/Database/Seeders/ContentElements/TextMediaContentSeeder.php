<?php

declare(strict_types=1);

namespace Narsil\Demo\Database\Seeders\ContentElements;

#region USE

use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Narsil\Base\Models\Storages\Asset;
use Narsil\Cms\Database\Seeders\Blocks\HeadlineBlockSeeder;
use Narsil\Cms\Database\Seeders\Blocks\LayoutBlockSeeder;
use Narsil\Cms\Database\Seeders\Blocks\TextMediaBlockSeeder as DefaultTextMediaBlockSeeder;
use Narsil\Cms\Enums\ContentElements\MediaPosition;
use Narsil\Cms\Models\Collections\Block;
use Narsil\Cms\Models\Pages\PageNode;

#endregion

final class TextMediaContentSeeder extends Seeder
{
    #region PUBLIC METHODS

    /**
     * @return array<int,array<string,mixed>>
     */
    public function run(): array
    {
        $asset = new ContentElementAssetSeeder()->run();
        $block = new DefaultTextMediaBlockSeeder()->run();
        $text = '<p>' . Arr::join(fake()->paragraphs(6), '</p><p>') . '</p>';

        $nodes = [];

        foreach (MediaPosition::cases() as $mediaPosition)
        {
            $nodes[] = [
                PageNode::BLOCK_ID => $block->{Block::ID},
                PageNode::RELATION_CHILDREN => [
                    DefaultTextMediaBlockSeeder::LAYOUT => [
                        LayoutBlockSeeder::SIZE => 'sm',
                    ],
                    DefaultTextMediaBlockSeeder::HEADING => [
                        HeadlineBlockSeeder::TITLE => $mediaPosition->value,
                    ],
                    DefaultTextMediaBlockSeeder::TEXT => $text,
                    DefaultTextMediaBlockSeeder::MEDIA => Asset::TABLE . '-' . $asset->getKey(),
                    DefaultTextMediaBlockSeeder::MEDIA_POSITION => $mediaPosition->value,
                ],
            ];
        }

        return $nodes;
    }

    #endregion
}
