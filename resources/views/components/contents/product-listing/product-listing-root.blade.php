<section
    data-cms-node="{{ $nodeId }}"
    {{ $attributes->twMerge('mx-auto flex max-w-5xl flex-col gap-6 px-4 py-8 sm:px-6 sm:py-12 lg:gap-8')->merge(['data-slot' => 'product-listing-root']) }}
>
    <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">{{ trans('narsil-demo::products.title') }}</h1>
    <div class="grid gap-4 md:grid-cols-2 lg:gap-6">
        @forelse ($products as $product)
            <article class="flex min-w-0 flex-col gap-4 rounded-xl border bg-card p-5 text-card-foreground sm:p-6">
                <div class="space-y-2">
                    <h2 class="text-xl font-semibold">{{ $product['title'] }}</h2>
                    <p class="font-medium">{{ $product['summary'] }}</p>
                    <p class="text-sm leading-relaxed">{{ $product['description'] }}</p>
                </div>
                <dl class="grid grid-cols-[auto_1fr] gap-x-4 gap-y-1 text-sm">
                    <dt class="font-medium">{{ trans('narsil-demo::products.sku') }}</dt>
                    <dd>{{ $product['sku'] }}</dd>
                    <dt class="font-medium">{{ trans('narsil-demo::products.brand') }}</dt>
                    <dd>{{ $product['brand'] }}</dd>
                </dl>
                <p class="mt-auto border-t pt-4 text-xl font-semibold tabular-nums">{{ $product['price'] }}</p>
            </article>
        @empty
            <p>{{ trans('narsil-demo::products.empty') }}</p>
        @endforelse
    </div>
    @if ($products->hasPages())
        <nav
            aria-label="{{ trans('narsil-demo::products.pagination') }}"
            class="flex flex-wrap items-center justify-center gap-2 border-t pt-5 text-sm sm:gap-3"
        >
            @if ($products->onFirstPage())
                <span aria-disabled="true" class="rounded-md border px-3 py-2 opacity-50">
                    {{ trans('narsil::pagination.previous_page') }}
                </span>
            @else
                <a
                    class="rounded-md border px-3 py-2 hover:bg-accent hover:text-accent-foreground focus-visible:outline-2 focus-visible:outline-offset-2"
                    href="{{ $products->previousPageUrl() }}"
                    rel="prev"
                >
                    {{ trans('narsil::pagination.previous_page') }}
                </a>
            @endif

            <span aria-current="page" class="px-2 font-medium tabular-nums">
                {{ trans('narsil-demo::products.page', ['current' => $products->currentPage(), 'last' => $products->lastPage()]) }}
            </span>

            @if ($products->hasMorePages())
                <a
                    class="rounded-md border px-3 py-2 hover:bg-accent hover:text-accent-foreground focus-visible:outline-2 focus-visible:outline-offset-2"
                    href="{{ $products->nextPageUrl() }}"
                    rel="next"
                >
                    {{ trans('narsil::pagination.next_page') }}
                </a>
            @else
                <span aria-disabled="true" class="rounded-md border px-3 py-2 opacity-50">
                    {{ trans('narsil::pagination.next_page') }}
                </span>
            @endif
        </nav>
    @endif
</section>
