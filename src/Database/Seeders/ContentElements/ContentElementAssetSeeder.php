<?php

declare(strict_types=1);

namespace Narsil\Demo\Database\Seeders\ContentElements;

#region USE

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Narsil\Base\Enums\LocaleEnum;
use Narsil\Base\Models\Storages\Asset;
use Narsil\Base\Services\Assets\AssetImageService;

#endregion

final class ContentElementAssetSeeder extends Seeder
{
    #region CONSTANTS

    /**
     * @var string
     */
    private const PATH = 'content-elements/sample-landscape.png';

    /**
     * @var string
     */
    private const PATH_WITH_CAPTION = 'content-elements/sample-landscape-captioned.png';

    #endregion

    #region PUBLIC METHODS

    /**
     * @param bool $withCaption
     *
     * @return Asset
     */
    public function run(bool $withCaption = false): Asset
    {
        $path = $this->getPath($withCaption);
        $image = File::get(__DIR__ . '/../../../../resources/images/' . self::PATH);
        Storage::disk('public')->put($path, $image);

        $asset = Asset::query()
            ->whereIn(Asset::PATH, [$path, Str::replaceEnd('.png', '.svg', $path)])
            ->first();

        if (!$asset)
        {
            $asset = new Asset();
        }

        $asset->{Asset::PATH} = $path;

        $dimensions = app(AssetImageService::class)->dimensions($path) ?? [];
        $asset->{Asset::HEIGHT} = $dimensions[Asset::HEIGHT] ?? null;

        $asset->{Asset::SOURCES} = app(AssetImageService::class)->generate($path, [
            'height' => 1,
            'width' => 1,
            'x' => 0,
            'y' => 0,
        ]);
        $asset->{Asset::WIDTH} = $dimensions[Asset::WIDTH] ?? null;

        $asset->setTranslations(Asset::ALT, [
            LocaleEnum::GERMAN->value => 'Beispielhafte Landschaft',
            LocaleEnum::ENGLISH->value => 'Sample landscape',
            LocaleEnum::FRENCH->value => 'Paysage exemple',
        ]);

        if ($withCaption)
        {
            $asset->setTranslations(Asset::CAPTION, [
                LocaleEnum::GERMAN->value => 'Ein ruhiger Blick über die Landschaft.',
                LocaleEnum::ENGLISH->value => 'A quiet view across the landscape.',
                LocaleEnum::FRENCH->value => 'Une vue paisible sur le paysage.',
            ]);
        }
        else
        {
            $asset->setTranslations(Asset::CAPTION, []);
        }

        $asset->save();

        return $asset;
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @param bool $withCaption
     *
     * @return string
     */
    private function getPath(bool $withCaption): string
    {
        $path = self::PATH;

        if ($withCaption)
        {
            $path = self::PATH_WITH_CAPTION;
        }

        return $path;
    }

    #endregion
}
