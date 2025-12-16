{{-- <div class="ps-product__header">
    <div class="ps-product__thumbnail" data-vertical="false">
        <div class="ps-product__images" data-arrow="true">
            @foreach ($productImages as $img)
                <div class="item"><img src="{{ RvMedia::getImageUrl($img) }}" alt="{{ $product->name }}"></div>
            @endforeach
        </div>
    </div>
    <div class="ps-product__info">
        <h1><a href="{{ $product->url }}">{!! BaseHelper::clean($product->name) !!}</a></h1>
        <div class="ps-product__meta">
            <p>{{ __('Brand') }}: <a href="{{ $product->brand->url }}">{{ $product->brand->name }}</a></p>
            @if (EcommerceHelper::isReviewEnabled())
                @if ($product->reviews_count > 0)
                    <div class="rating_wrap">
                        <div class="rating">
                            <div class="product_rate" style="width: {{ $product->reviews_avg * 20 }}%"></div>
                        </div>
                        <span class="rating_num">({{ $product->reviews_count }} {{ __('reviews') }})</span>
                    </div>
                @endif
            @endif
        </div>
        <h4 class="ps-product__price @if ($product->front_sale_price !== $product->price) sale @endif"><span>{{ format_price($product->front_sale_price_with_taxes) }}</span> @if ($product->front_sale_price !== $product->price) <del>{{ format_price($product->price_with_taxes) }} </del> @endif</h4>
        <div class="ps-product__desc">
            <div class="ps-list--dot">
                {!! apply_filters('ecommerce_before_product_description', null, $product) !!}
                {!! BaseHelper::clean($product->description) !!}
                {!! apply_filters('ecommerce_after_product_description', null, $product) !!}
            </div>
        </div>
        @if ($product->variations()->count() > 0)
            <div class="pr_switch_wrap">
                {!! render_product_swatches($product, [
                    'selected' => $selectedAttrs,
                    'view'     => Theme::getThemeNamespace() . '::views.ecommerce.attributes.swatches-renderer'
                ]) !!}
            </div>
            <div class="number-items-available" style="display: none; margin-bottom: 10px;"></div>
        @endif

        @if ($product->options()->count() > 0 && isset($product->toArray()['options']))
            <div class="pr_switch_wrap" id="product-option">
                {!! render_product_options($product, $product->toArray()['options']) !!}
            </div>
        @endif

        <form class="add-to-cart-form" method="POST" action="{{ route('public.cart.add-to-cart') }}">
            @csrf
            <div class="ps-product__shopping">
                <input type="hidden" name="id" class="hidden-product-id" value="{{ ($product->is_variation || !$product->defaultVariation->product_id) ? $product->id : $product->defaultVariation->product_id }}"/>
                <input type="hidden" name="qty" value="1">
                @if (EcommerceHelper::isCartEnabled())
                    <button class="ps-btn ps-btn--black" type="submit">{{ __('Add to cart') }}</button>
                    @if (EcommerceHelper::isQuickBuyButtonEnabled())
                        <button class="ps-btn" type="submit" name="checkout">{{ __('Buy Now') }}</button>
                    @endif
                @endif
                <div class="ps-product__actions">
                    @if (EcommerceHelper::isWishlistEnabled())
                        <a class="js-add-to-wishlist-button" href="#" data-url="{{ route('public.wishlist.add', $product->id) }}"><i class="icon-heart"></i></a>
                    @endif
                    @if (EcommerceHelper::isCompareEnabled())
                        <a class="js-add-to-compare-button" href="#" data-url="{{ route('public.compare.add', $product->id) }}"><i class="icon-chart-bars"></i></a>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div> --}}

<div class="ps-product__header">
    <div class="ps-product__thumbnail" data-vertical="false">
        <div class="ps-product__images" data-arrow="true">
            @if (!empty($productImages))
                @foreach ($productImages as $img)
                    <div class="item">
                        {{-- <img src="{{ RvMedia::getImageUrl($img) }}" alt="{{ $product->name }}"> --}}
                        <img src="{{ RvMedia::getImageUrl(str_replace('storage/', 'storage/', $img)) }}"
                            alt="{{ $product->name }}">
                    </div>
                @endforeach
            @else
                <div class="item">
                    <img src="{{ RvMedia::getImageUrl($product->thumbnail) }}" alt="{{ $product->name }}">
                </div>
            @endif
        </div>
    </div>

    <div class="ps-product__info">

        {{-- <input type="hidden" class="hidden-product-id" value=""> --}}

        <input type="hidden" class="hidden-product-id" value="{{ $product->id }}">
        <input type="hidden" class="hidden-product-name" value="{{ BaseHelper::clean($product->name) }}">
        <input type="hidden" class="hidden-variant-id" value="">
        {{-- trường ẩn để lấy dữ liệu --}}

        <h1>
            <a href="{{ $product->url }}">
                {!! BaseHelper::clean($product->name) !!}
            </a>
        </h1>

        <div class="ps-product__meta">
            <p>Thương hiệu:
                @if ($product->brand)
                    <a href="#">{{ $product->brand->name }}</a>
                @else
                    <span>Không có</span>
                @endif
            </p>
            <p>Danh mục:
                @if ($product->category)
                    <a href="#">{{ $product->category->name }}</a>
                @else
                    <span>Không có</span>
                @endif
            </p>
        </div>

        <h4 class="ps-product__price">
            <span>{{ number_format($product->price, 0, ',', '.') }}₫</span>
        </h4>

        <div class="ps-product__desc">
            <div class="ps-list--dot">
                {!! BaseHelper::clean($product->short_description) !!}
            </div>
        </div>

{{--        --}}{{-- NÚT DEBUG --}}
{{--        <button id="debug-cart-data" class="ps-btn ps-btn--gray mt-2 w-100" type="button">--}}
{{--            <i class="fa fa-bug"></i> Debug Dữ liệu Giỏ hàng--}}
{{--        </button>--}}



        {{-- Nút thêm vào giỏ hàng (chỉ hiển thị UI, chưa xử lý) --}}
        <div class="ps-product__shopping">

                <form method="POST" action="{{ route('public.cart.add-to-cart') }}" class="add-to-cart-form" data-cart-url="{{ route('public.ajax.cart') }}">
                    @csrf
                    <input type="hidden" name="id" value="{{ $product->id }}">
                    <input type="hidden" name="qty" value="1">
                    <input type="hidden" name="variant_id" value="" class="hidden-variant-id">

                    {{-- Nếu có options thì thêm vào giống product-detail --}}
{{--                    @foreach ($product->options->unique('id') as $option)--}}
{{--                        <input type="hidden" name="options[{{ $option->id }}]" value="">--}}
{{--                    @endforeach--}}

                    <div class="variant-selection mt-3">
                        @if (!$hasVariantAttributes)
                            {{-- Trường hợp KHÔNG dùng thuộc tính: chọn theo tên variant --}}
                            <div class="pr_switch_wrap">
                                <div class="d-flex gap-2 flex-wrap">
                                    @foreach ($product->variants as $variant)
                                        <label class="variant-option @if ($loop->first) active @endif"
                                               data-variant-id="{{ $variant->id }}"
                                               style="cursor:pointer; padding:8px 16px; border:1px solid #ddd; border-radius:4px; font-size:0.9em; transition:all 0.2s;">
                                            {{ $variant->name }}
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            {{-- Trường hợp CÓ thuộc tính: chọn theo swatch --}}
                            <div class="attribute-swatch">
                                @foreach ($attributesForSwatch as $attribute)
                                    <div class="mb-3">
                                        <strong class="d-block mb-2">{{ $attribute->name }}:</strong>
                                        <div class="d-flex gap-2 flex-wrap">
                                            @foreach ($attribute->options as $value)
                                                <label class="attr-option" data-attr="{{ $attribute->name }}"
                                                       data-value="{{ $value }}"
                                                       style="cursor:pointer; padding:8px 16px; border:1px solid #ddd; border-radius:4px; font-size:0.9em; transition:all 0.2s;">
                                                    {{ $value }}
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach


                                {{-- <div class="selected-combination mt-2 text-muted small">
                            <span id="selected-info">Chọn: <span id="selected-text">Phiên bản đầu tiên</span></span>
                        </div> --}}
                            </div>
                        @endif
                    </div>

                    @foreach ($product->options->unique('id') as $option)
                        <div class="product-option mb-3">
                            <div class="font-bold mb-1">{{ $option->name }}</div>

                            @if ($option->option_type == 'Dropdown')
{{--                                <select name="option_{{ $option->id }}" class="form-select">--}}
                                <select name="options[{{ $option->id }}]" class="form-select">
                                    <option value="" data-affect-price="0" data-affect-type="">Chọn 1 tùy chọn</option>
                                    @foreach ($option->values as $value)
                                        <option value="{{ $value->id }}" data-affect-price="{{ $value->affect_price ?? 0 }}"
                                                data-affect-type="{{ $value->affect_type ?? '' }}">
                                            {{ $value->value }}
                                            @if ($value->affect_price)
                                                ({{ $value->affect_type ? '+' . $value->affect_price . '%' : '+₫' . number_format($value->affect_price) }})
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                            @elseif ($option->option_type == 'Radio')
                                <div class="option-values">
                                    @foreach ($option->values as $value)
                                        <label>
{{--                                            <input type="radio" name="option_{{ $option->id }}" value="{{ $value->id }}"--}}
                                            <input type="radio" name="options[{{ $option->id }}]" value="{{ $value->id }}"
                                                   data-affect-price="{{ $value->affect_price ?? 0 }}"
                                                   data-affect-type="{{ $value->affect_type ?? '' }}">
                                            {{ $value->value }}
                                            @if ($value->affect_price)
                                                ({{ $value->affect_type ? '+' . $value->affect_price . '%' : '+₫' . number_format($value->affect_price) }})
                                            @endif
                                        </label>
                                    @endforeach
                                </div>
                            @elseif ($option->option_type == 'Checkbox')
                                <div class="option-values">
                                    @foreach ($option->values as $value)
                                        <label>
{{--                                            <input type="checkbox" name="option_{{ $option->id }}[]" value="{{ $value->id }}"--}}
                                            <input type="checkbox" name="options[{{ $option->id }}][]" value="{{ $value->id }}"
                                                   data-affect-price="{{ $value->affect_price ?? 0 }}"
                                                   data-affect-type="{{ $value->affect_type ?? '' }}">
                                            {{ $value->value }}
                                            @if ($value->affect_price)
                                                ({{ $value->affect_type ? '+' . $value->affect_price . '%' : '+₫' . number_format($value->affect_price) }})
                                            @endif
                                        </label>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach

                    <button type="submit" class="ps-btn ps-btn--black add-to-cart-button" name="add_to_cart" value="1">
                        {{ __('Add to cart') }}
                    </button>

                    <button type="submit" class="ps-btn add-to-cart-button" name="checkout" value="1">
                        {{ __('Buy Now') }}
                    </button>
                </form>
            <div class="ps-product__actions">
                <a href="#" class="js-add-to-wishlist-button"><i class="icon-heart"></i></a>
                <a href="#" class="js-add-to-compare-button"><i class="icon-chart-bars"></i></a>
            </div>
        </div>
    </div>
</div>

<script>
    window.variantData = {!! json_encode($variantData) !!};
</script>


<style>
    .variant-option,
    .attr-option {
        margin: 4px;
        /* cách đều 4px, có thể tăng lên 6px hoặc 8px */
    }


    /* Variant theo tên */
    .variant-option.active {
        background-color: #d0f0fd;
        /* xanh nhạt */
        border-color: #0099ff;
        /* viền xanh */
        font-weight: 600;
    }

    /* Thuộc tính swatch */
    .attr-option.active {
        background-color: #d0f0fd;
        border-color: #0099ff;
        font-weight: 600;
    }

    /* Option bị disable */
    .variant-option.disabled,
    .attr-option.disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    /* Hover (chỉ khi không disabled) */
    .variant-option:hover:not(.disabled),
    .attr-option:hover:not(.disabled) {
        border-color: #0099ff;
    }

    .product-option {
        margin-bottom: 1rem;
    }

    .option-values {
        display: flex;
        flex-wrap: wrap;
        /* tự xuống dòng nếu chật */
        gap: 12px;
        /* khoảng cách giữa các lựa chọn */
        align-items: center;
    }

    .option-values label {
        display: flex;
        align-items: center;
        gap: 4px;
        margin: 0;
        cursor: pointer;
    }
</style>
