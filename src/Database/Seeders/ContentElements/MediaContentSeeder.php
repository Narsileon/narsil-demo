<?php

declare(strict_types=1);

namespace Narsil\Demo\Database\Seeders\ContentElements;

#region USE

use Illuminate\Database\Seeder;
use Narsil\Base\Models\Storages\Asset;
use Narsil\Cms\Database\Seeders\Blocks\MediaBlockSeeder;
use Narsil\Cms\Models\Collections\Block;
use Narsil\Cms\Models\Pages\PageNode;

#endregion

final class MediaContentSeeder extends Seeder
{
    #region PUBLIC METHODS

    /**
     * @return array<int,array<string,mixed>>
     */
    public function run(): array
    {
        $assetSeeder = new ContentElementAssetSeeder();
        $mediaBlock = new MediaBlockSeeder()->run();
        $assetWithoutCaption = $assetSeeder->run();
        $assetWithCaption = $assetSeeder->run(withCaption: true);

        return [
            $this->getMediaNode($mediaBlock, $assetWithoutCaption),
            $this->getMediaNode($mediaBlock, $assetWithCaption),
        ];
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @param Block $block
     * @param Asset $asset
     *
     * @return array<string,mixed>
     */
    private function getMediaNode(Block $block, Asset $asset): array
    {
        return [
            PageNode::BLOCK_ID => $block->{Block::ID},
            PageNode::RELATION_CHILDREN => [
                MediaBlockSeeder::MEDIA => Asset::TABLE . '-' . $asset->getKey(),
            ],
        ];
    }

    #endregion
}
