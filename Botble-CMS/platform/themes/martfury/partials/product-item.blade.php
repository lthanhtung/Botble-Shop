@if ($product)
    <div class="ps-product__thumbnail">
        <a href="{{ $product->url }}">
            {{--            {!! RvMedia::image($product->thumbnail, $product->name,'small') !!} --}}
            <img src="{{ asset('storage/' . $product->thumbnail) }}" alt="{{ $product->name }}">

        </a>

        {{-- Hiển thị badge: hết hàng hoặc giảm giá --}}
        @if ($product->stock_quantity <= 0)
            <div class="ps-product__badges">
                <span class="ps-product__badge out-stock">{{ __('Out Of Stock') }}</span>
            </div>
        @endif

        <ul class="ps-product__actions">
            {{-- <li>
                <a class="add-to-cart-button" href="#" title="{{ __('Add To Cart') }}">
                    <i class="icon-bag2"></i>
                </a>
            </li> --}}

            {{-- <li>
                <a class="add-to-cart-button" href="#" data-id="{{ $product->id }}"
                    data-url="{{ route('public.cart.add-to-cart') }}" title="{{ __('Add To Cart') }}">
                    <i class="icon-bag2"></i>
                </a>
            </li> --}}

            <li>
                <a class="add-to-cart-button" href="#" data-id="{{ $product->id }}"
                   data-variant-id="{{ $product->variants->first()?->id ?? '' }}"
                   data-product-name="{{ $product->name }}"
                   data-variant-name="{{ $product->variants->first()?->name ?? '' }}"
                   data-url="{{ route('public.cart.add-to-cart') }}" title="{{ __('Add To Cart') }}">
                    <i class="icon-bag2"></i>
                </a>
            </li>

            <li>
                <a class="js-quick-view-button" href="#" title="{{ __('View Detail') }}"
                    data-url="{{ route('public.ajax.quick-view', $product->id) }}">
                    <i class="icon-eye"></i>
                </a>
            </li>
            <li>
                <a class="js-add-to-wishlist-button" href="#" title="{{ __('Add to Wishlist') }}">
                    <i class="icon-heart"></i>
                </a>
            </li>
            <li>
                <a class="js-add-to-compare-button" href="#" title="{{ __('Compare') }}">
                    <i class="icon-chart-bars"></i>
                </a>
            </li>
        </ul>
    </div>

    <div class="ps-product__container">
        <div class="ps-product__content">
            <a class="ps-product__title" href="{{ $product->url }}">
                {!! BaseHelper::clean($product->name) !!}
            </a>

            {{--            @if (!empty($product->short_description)) --}}
            {{--                <p class="ps-product__desc"> --}}
            {{--                    {{ Str::limit($product->short_description, 60) }} --}}
            {{--                </p> --}}
            {{--            @endif --}}

            {{-- Hiển thị giá --}}
            <p class="ps-product__price">
                {{--                {{ format_price($product->price) }} --}}
                {{ number_format($product->price, 0, ',', '.') }} ₫
            </p>
        </div>
    </div>
@endif
