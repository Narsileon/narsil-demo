<?php

declare(strict_types=1);

namespace Narsil\Demo\Database\Seeders;

#region USE

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Narsil\Cms\Models\Globals\Header;
use Narsil\Cms\Models\Sites\Site;

#endregion

final class HeaderSeeder extends Seeder
{
    #region PUBLIC METHODS

    /**
     * @param Site $site
     *
     * @return Header
     */
    public function run(Site $site): Header
    {
        return DB::transaction(function () use ($site): Header
        {
            $header = $this->createHeader();

            $this->associateHeader($site, $header);

            return $header;
        });
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @param Site $site
     * @param Header $header
     *
     * @return void
     */
    private function associateHeader(Site $site, Header $header): void
    {
        $site->header()->associate($header);

        $site->save();
    }

    /**
     * @return Header
     */
    private function createHeader(): Header
    {
        $header = Header::firstWhere(Header::SLUG, 'main');

        if (!$header)
        {
            $header = Header::factory()->create([
                Header::SLUG => 'main',
            ]);
        }

        return $header;
    }

    #endregion
}
