@if ($products->count())
    <div class="ps-panel__content">
        @foreach($products as $product)
            <div class="ps-product ps-product--wide ps-product--search-result">
                <div class="ps-product__thumbnail">
{{--                    <a href="{{ route('public.products.show', ['id' => $product->id]) }}">--}}
                    <a href="{{ $product->url }}">
                        {!! RvMedia::image($product->thumbnail, $product->name) !!}
                    </a>
                </div>

                <div class="ps-product__content">
{{--                    <a class="ps-product__title" href="{{ route('public.products.show', ['id' => $product->id]) }}">--}}
                    <a class="ps-product__title" href="{{$product->url}}">
                        {{ $product->name }}
                    </a>

                    @if(!empty($product->short_description))
                        <p class="ps-product__desc">{{ Str::limit(strip_tags($product->short_description), 80) }}</p>
                    @endif

                    <p class="ps-product__price">
                        {{ number_format($product->price, 0, ',', '.') }} ₫
                    </p>
                </div>
            </div>
        @endforeach
    </div>

    <div class="ps-panel__footer text-center">
        <a href="{{ route('public.products') }}?q={{ $query }}">{{ __('See all results') }}</a>
    </div>
@else
    <div class="text-center">{{ __('No products found.') }}</div>
@endif
