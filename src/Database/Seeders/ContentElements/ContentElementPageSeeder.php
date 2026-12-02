<?php

declare(strict_types=1);

namespace Narsil\Demo\Database\Seeders\ContentElements;

#region USE

use Illuminate\Support\Arr;
use Narsil\Cms\Database\Seeders\PageSeeder;
use Narsil\Cms\Enums\SEO\RobotsEnum;
use Narsil\Cms\Models\Collections\Template;
use Narsil\Cms\Models\Pages\Page;
use Narsil\Cms\Models\Sites\Site;
use Narsil\Cms\Models\Sites\SitePage;
use Narsil\Demo\Database\Seeders\Templates\StandardTemplateSeeder;

#endregion

final class ContentElementPageSeeder extends PageSeeder
{
    #region CONSTRUCTOR

    /**
     * @param string $slug
     * @param string $title
     * @param array<string,mixed>|array<int,array<string,mixed>> $nodes
     * @param int|null $parentId
     *
     * @return void
     */
    public function __construct(
        string $slug,
        string $title,
        array $nodes,
        ?int $parentId = null,
    ) {
        $this->nodes = $this->normalizeNodes($nodes);
        $this->parentId = $parentId;
        $this->slug = $slug;
        $this->title = $title;
    }

    #endregion

    #region PROPERTIES

    /**
     * @var array<int,array<string,mixed>>
     */
    private readonly array $nodes;

    /**
     * @var int|null
     */
    private readonly ?int $parentId;

    /**
     * @var string
     */
    private readonly string $slug;

    /**
     * @var string
     */
    private readonly string $title;

    #endregion

    #region PROTECTED METHODS

    /**
     * {@inheritDoc}
     */
    protected function attributes(): array
    {
        return [
            Page::ROBOTS => RobotsEnum::NONE->value,
            Page::SHOW_IN_MENU => true,
            Page::SLUG => $this->slug,
            Page::TITLE => $this->title,
        ];
    }

    /**
     * {@inheritDoc}
     */
    protected function data(SitePage $sitePage, Template $template): array
    {
        return [
            StandardTemplateSeeder::CONTENT => $this->nodes,
        ];
    }

    /**
     * {@inheritDoc}
     */
    protected function placement(Site $site): array
    {
        return [
            SitePage::PARENT_ID => $this->parentId,
        ];
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @param array<string,mixed>|array<int,array<string,mixed>> $content
     *
     * @return array<int,array<string,mixed>>
     */
    private function normalizeNodes(array $content): array
    {
        if (Arr::isList($content))
        {
            $nodes = $content;
        }
        else
        {
            $nodes = [$content];
        }

        return $nodes;
    }

    #endregion
}
