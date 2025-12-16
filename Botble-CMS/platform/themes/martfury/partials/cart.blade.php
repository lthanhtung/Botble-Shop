{{-- <div class="ps-cart__content">
    @if (Cart::instance('cart')->count() > 0 && Cart::instance('cart')->products()->count() > 0)
        <div class="ps-cart__items">
            <div class="ps-cart__items__body">
                @php
                    $products = Cart::instance('cart')->products();
                @endphp
                @if (count($products))
                    @foreach (Cart::instance('cart')->content() as $key => $cartItem)
                        @php
                            $product = $products->find($cartItem->id);
                        @endphp

                        @if (!empty($product))
                            <div class="ps-product--cart-mobile">
                                <div class="ps-product__thumbnail">
                                    <a href="{{ $product->original_product->url }}">
                                        {!! RvMedia::image($cartItem->options->image, $product->original_product->name, 'thumb') !!}
                                    </a>
                                </div>
                                <div class="ps-product__content">
                                    <a class="ps-product__remove remove-cart-item" href="#"
                                        data-url="{{ route('public.cart.remove', $cartItem->rowId) }}"><i
                                            class="icon-cross"></i></a>
                                    <a href="{{ $product->original_product->url }}">
                                        {{ $product->original_product->name }} @if ($product->isOutOfStock())
                                            <span class="stock-status-label">({!! $product->stock_status_html !!})</span>
                                        @endif
                                    </a>
                                    <p class="mb-0">
                                        <small>
                                            <span class="d-inline-block">{{ $cartItem->qty }} x</span> <span
                                                class="cart-price">{{ format_price($cartItem->price) }} @if ($product->front_sale_price != $product->price)
                                                    <small><del>{{ format_price($product->price) }}</del></small>
                                                @endif
                                            </span>
                                        </small>
                                    </p>
                                    <p class="mb-0">
                                        <small><small>{{ $cartItem->options['attributes'] ?? '' }}</small></small>
                                    </p>

                                    @if (!empty($cartItem->options['options']))
                                        {!! render_product_options_info($cartItem->options['options'], $product, true) !!}
                                    @endif

                                    @if (!empty($cartItem->options['extras']) && is_array($cartItem->options['extras']))
                                        @foreach ($cartItem->options['extras'] as $option)
                                            @if (!empty($option['key']) && !empty($option['value']))
                                                <p class="mb-0"><small>{{ $option['key'] }}: <strong>
                                                            {{ $option['value'] }}</strong></small></p>
                                            @endif
                                        @endforeach
                                    @endif
                                    @if (is_plugin_active('marketplace') && $product->original_product->store->id)
                                        <p class="d-block mb-0 sold-by">
                                            <small>{{ __('Sold by') }}: <a
                                                    href="{{ $product->original_product->store->url }}">{{ $product->original_product->store->name }}</a>
                                            </small>
                                        </p>
                                    @endif
                                </div>
                            </div>
                        @endif
                    @endforeach
                @endif
            </div>
        </div>
        <div class="ps-cart__footer">
            @if (EcommerceHelper::isTaxEnabled())
                <h5>{{ __('Sub Total') }}:<strong>{{ format_price(Cart::instance('cart')->rawSubTotal()) }}</strong>
                </h5>
                <h5>{{ __('Tax') }}:<strong>{{ format_price(Cart::instance('cart')->rawTax()) }}</strong></h5>
                <h3>{{ __('Total') }}:<strong>{{ format_price(Cart::instance('cart')->rawSubTotal() + Cart::instance('cart')->rawTax()) }}</strong>
                </h3>
            @else
                <h3>{{ __('Sub Total') }}:<strong>{{ format_price(Cart::instance('cart')->rawSubTotal()) }}</strong>
                </h3>
            @endif
            <figure>
                <a class="ps-btn" href="{{ route('public.cart') }}">{{ __('View Cart') }}</a>
                @if (session('tracked_start_checkout'))
                    <a href="{{ route('public.checkout.information', session('tracked_start_checkout')) }}"
                        class="ps-btn">{{ __('Checkout') }}</a>
                @endif
            </figure>
        </div>
    @else
        <div class="ps-cart__items ps-cart_no_items">
            <span class="cart-empty-message">{{ __('No products in the cart.') }}</span>
        </div>
    @endif
</div> --}}

@php
    use Botble\ProductManager\Cart\Cart;
    $cartItems = Cart::content();
@endphp

<div class="ps-cart__content">
    @if ($cartItems->count() > 0)
        <div class="ps-cart__items">
            <div class="ps-cart__items__body">
                @foreach ($cartItems as $item)
                    @php
                        $product = \Botble\ProductManager\Models\Products::find($item['id']);
                        $image = $item['options']['image'] ?? ($product->thumbnail ?? asset('images/placeholder.jpg'));
                        //                        $url = $product->url;
                        $url = $item['options']['product_url'] ?? ($product->url ?? '#');

                    @endphp

                    <div class="ps-product--cart-mobile">
                        <div class="ps-product__thumbnail">
                            <a href="{{ $url }}">
                                <img src="{{ asset('storage/' . ltrim($image, 'storage/')) }}" alt="{{ $item['name'] }}"
                                    style="width:60px; height:60px; object-fit:cover;">
                            </a>
                        </div>
                        <div class="ps-product__content">
                            <a class="ps-product__remove" href="#"
                                onclick="event.preventDefault(); removeFromCart('{{ $item['rowId'] }}',this)">
                                <i class="icon-cross"></i>
                            </a>

                            <!-- Tên sản phẩm + variant -->
                            <a href="{{ $url }}">
                                {{ $item['name'] }}
                            </a>
                            @if (!empty($item['options']['variant_name']))
                                <p class="mb-0">
                                    <small>({{ $item['options']['variant_name'] }})</small>
                                </p>
                            @endif

                            <!-- Qty x Price tổng -->
                            <p class="mb-0">
                                <small>
                                    <span>{{ $item['qty'] }} x {{ number_format($item['price'], 0, ',', '.') }}₫</span>
                                </small>
                            </p>

                            <!-- Các attributes / options -->
                            @if (!empty($item['options']['attributes']) && is_array($item['options']['attributes']))
                                @foreach ($item['options']['attributes'] as $attr)
                                    <p class="mb-0 d-flex justify-content-between">
                                        <small>
                                            {{ $attr['name'] }}:
                                            <strong class="strong-bolder">
                                                {{ $attr['value'] }}
                                            </strong>
                                        </small>
                                        {{--                                        @if ($attr['price'] > 0) --}}
                                        {{--                                            <small class="text-end"> --}}
                                        {{--                                                <strong class="strong-bolder"> --}}
                                        {{--                                                    +{{ number_format($attr['price'], 0, ',', '.') }}₫ --}}
                                        {{--                                                </strong> --}}
                                        {{--                                            </small> --}}
                                        {{--                                        @endif --}}
                                    </p>
                                @endforeach
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="ps-cart__footer">
            <h3>{{ __('Tổng cộng') }}: <strong>{{ number_format(Cart::total(), 0, ',', '.') }}₫</strong></h3>
            <figure>
                <a class="ps-btn" href="{{ route('public.cart') }}">{{ __('Xem giỏ hàng') }}</a>
            </figure>
        </div>
    @else
        <div class="ps-cart__items ps-cart_no_items">
            <span class="cart-empty-message">{{ __('Giỏ hàng trống') }}</span>
        </div>
    @endif
</div>

{{-- <script>
    function removeFromCart(rowId) {
        $.post('{{ route('public.cart.remove') }}', {
            _token: '{{ csrf_token() }}',
            rowId: rowId
        }, function() {
            $.get('{{ route('public.ajax.cart') }}', function(res) {
                $('.ps-cart--mobile').html(res.data.html);
                $('.btn-shopping-cart span i').text(res.data.count);
            });
        });
    }
</script> --}}

<script>
    function removeFromCart(rowId, button) {
        // LẤY ITEM CHA
        let $item = $(button).closest('.ps-product--cart-mobile');

        // THÊM HIỆU ỨNG XOAY
        $item.addClass('content-loading');

        $.post('{{ route('public.cart.remove') }}', {
            _token: '{{ csrf_token() }}',
            rowId: rowId
        }, function(res) {
            if (res.error) {
                $item.removeClass('content-loading');
                Theme.showError(res.message);
                return;
            }

            // CẬP NHẬT GIỎ + SỐ LƯỢNG
            $('.ps-cart--mobile').html(res.data.html);
            $('.btn-shopping-cart span i').text(res.data.count);

            // HIỆU ỨNG THÀNH CÔNG
            Theme.showSuccess(res.message);

            // Lazy load
            if (typeof Theme.lazyLoadInstance !== 'undefined') {
                Theme.lazyLoadInstance.update();
            }
        }).fail(function() {
            $item.removeClass('content-loading');
            Theme.showError('Lỗi kết nối!');
        });
    }
</script>

<style>
    .strong-bolder {
        font-weight: bolder !important;
    }
</style>
