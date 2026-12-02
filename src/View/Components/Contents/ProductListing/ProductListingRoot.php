<?php

declare(strict_types=1);

namespace Narsil\Demo\View\Components\Contents\ProductListing;

#region USE

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Arr;
use Illuminate\Support\Number;
use Illuminate\View\Component;
use Narsil\Pim\Models\Entities\Entity;
use Narsil\Pim\Models\Entities\EntityRevision;
use Narsil\Pim\Services\ContentResolver;

#endregion

final class ProductListingRoot extends Component
{
    #region CONSTRUCTOR

    /**
     * @param array $contentData
     * @param string|null $nodeId
     *
     * @return void
     */
    public function __construct(array $contentData, ?string $nodeId = null)
    {
        $this->nodeId = $nodeId;
        $this->products = $this->getProducts($contentData);
    }

    #endregion

    #region PROPERTIES

    /**
     * @var string|null
     */
    public readonly ?string $nodeId;

    /**
     * @var LengthAwarePaginator
     */
    public readonly LengthAwarePaginator $products;

    #endregion

    #region PUBLIC METHODS

    /**
     * @return View
     */
    public function render(): View
    {
        return view('narsil-demo::components.contents.product-listing.product-listing-root');
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @param array $contentData
     *
     * @return LengthAwarePaginator
     */
    private function getProducts(array $contentData): LengthAwarePaginator
    {
        $reference = Arr::get($contentData, 'collection');

        if (is_array($reference))
        {
            $reference = $reference['identifier'] ?? null;
        }

        $resolver = app(ContentResolver::class);
        $products = $resolver->collection($reference)
            ->orderBy(Entity::ID)
            ->paginate(perPage: 6, pageName: 'products_page')
            ->withQueryString();
        $products->setCollection($products->getCollection()->map(function (Entity $entity) use ($resolver): array
        {
            $revision = $entity->{Entity::RELATION_PUBLISHED_REVISION};
            $content = $resolver->content($revision);

            return [
                'brand' => $this->localized(Arr::get($content, 'details.brand', '')),
                'description' => $this->localized($content['description'] ?? ''),
                'price' => Number::currency((float) ($content['price'] ?? 0), in: 'EUR', locale: app()->getLocale()),
                'sku' => $this->localized(Arr::get($content, 'details.sku', '')),
                'summary' => $this->localized($content['summary'] ?? ''),
                'title' => $revision->{EntityRevision::TITLE},
            ];
        }));

        return $products;
    }

    /**
     * @param mixed $value
     *
     * @return string
     */
    private function localized(mixed $value): string
    {
        if (is_array($value))
        {
            $value = $value[app()->getLocale()] ?? $value[config('app.fallback_locale')] ?? '';
        }

        return (string) $value;
    }

    #endregion
}
