{{-- Breadcrumb --}}
{{-- {!! Theme::partial('breadcrumb') !!} --}}

{{--<div class="ps-page--product">--}}
{{--    <div class="ps-container" id="app">--}}
{{--        <div class="ps-page__container">--}}
{{--            <div class="ps-page__left">--}}
{{--                <div class="ps-product--detail ps-product--fullwidth">--}}
{{--                    <div class="ps-product__header">--}}

{{--                        --}}{{-- ẢNH SẢN PHẨM --}}
{{--                        <div class="ps-product__thumbnail" data-vertical="true">--}}
{{--                            <figure>--}}
{{--                                <div class="ps-wrapper">--}}
{{--                                    <div class="ps-product__gallery" data-arrow="false">--}}
{{--                                        @if ($productImages->count() > 0)--}}
{{--                                            @foreach ($productImages as $img)--}}
{{--                                                <div class="item">--}}
{{--                                                    <a--}}
{{--                                                        href="{{ asset('storage/' . ltrim($img->image_url, 'storage/')) }}">--}}
{{--                                                        <img src="{{ asset('storage/' . ltrim($img->image_url, 'storage/')) }}"--}}
{{--                                                            alt="{{ $product->name }}" />--}}
{{--                                                    </a>--}}
{{--                                                </div>--}}
{{--                                            @endforeach--}}
{{--                                        @elseif($product->thumbnail)--}}
{{--                                            <div class="item">--}}
{{--                                                <a--}}
{{--                                                    href="{{ asset('storage/' . ltrim($product->thumbnail, 'storage/')) }}">--}}
{{--                                                    <img src="{{ asset('storage/' . ltrim($product->thumbnail, 'storage/')) }}"--}}
{{--                                                        alt="{{ $product->name }}" />--}}
{{--                                                </a>--}}
{{--                                            </div>--}}
{{--                                        @else--}}
{{--                                            <div class="item">--}}
{{--                                                <a href="https://via.placeholder.com/600x600/eee/999?text=No+Image">--}}
{{--                                                    <img src="https://via.placeholder.com/600x600/eee/999?text=No+Image"--}}
{{--                                                        alt="No Image" />--}}
{{--                                                </a>--}}
{{--                                            </div>--}}
{{--                                        @endif--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </figure>--}}

{{--                            --}}{{-- THUMBNAIL NHỎ --}}
{{--                            <div class="ps-product__variants" data-item="4">--}}
{{--                                @if ($productImages->count() > 0)--}}
{{--                                    @foreach ($productImages as $img)--}}
{{--                                        <div class="item">--}}
{{--                                            <img src="{{ asset('storage/' . ltrim($img->image_url, 'storage/')) }}"--}}
{{--                                                onclick="changeMainImage(this.src)"--}}
{{--                                                style="cursor:pointer; width:80px; height:80px; object-fit:cover; border:2px solid transparent;"--}}
{{--                                                onmouseover="this.style.borderColor='#ddd'"--}}
{{--                                                onmouseout="this.style.borderColor='transparent'" />--}}
{{--                                        </div>--}}
{{--                                    @endforeach--}}
{{--                                @elseif($product->thumbnail)--}}
{{--                                    <div class="item">--}}
{{--                                        <img src="{{ asset('storage/' . ltrim($product->thumbnail, 'storage/')) }}"--}}
{{--                                            onclick="changeMainImage(this.src)"--}}
{{--                                            style="cursor:pointer; width:80px; height:80px; object-fit:cover; border:2px solid #ddd;" />--}}
{{--                                    </div>--}}
{{--                                @else--}}
{{--                                    <div class="item">--}}
{{--                                        <img src="https://via.placeholder.com/80x80/eee/999?text=No+Image"--}}
{{--                                            style="width:80px; height:80px; object-fit:cover; border:2px solid #ddd;" />--}}
{{--                                    </div>--}}
{{--                                @endif--}}
{{--                            </div>--}}
{{--                        </div>--}}

{{--                        --}}{{-- THÔNG TIN SẢN PHẨM --}}
{{--                        <div class="ps-product__info">--}}
{{--                            <h1>{{ $product->name }}</h1>--}}

{{--                            <div class="ps-product__meta">--}}
{{--                                @if ($product->brand)--}}
{{--                                    <p>{{ __('Thương hiệu') }}: <a href="#">{{ $product->brand->name }}</a></p>--}}
{{--                                @endif--}}
{{--                            </div>--}}

{{--                            --}}{{-- GIÁ --}}
{{--                            <h4 class="ps-product__price">--}}
{{--                                <span--}}
{{--                                    id="variant-price">{{ number_format($selectedVariant->price ?? $product->price, 0, ',', '.') }}₫</span>--}}
{{--                            </h4>--}}

{{--                            --}}{{-- MÔ TẢ NGẮN --}}
{{--                            @if ($product->short_description)--}}
{{--                                <div class="ps-product__desc">--}}
{{--                                    <div class="ps-list--dot">--}}
{{--                                        {!! BaseHelper::clean($product->short_description) !!}--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            @endif--}}

{{--                            --}}{{-- BIẾN THỂ --}}
{{--                            <div class="variant-selection mt-3">--}}
{{--                                @if (!$hasVariantAttributes)--}}
{{--                                    <div class="pr_switch_wrap">--}}
{{--                                        <div class="d-flex gap-2 flex-wrap">--}}
{{--                                            @foreach ($product->variants as $variant)--}}
{{--                                                <label--}}
{{--                                                    class="variant-option @if ($loop->first) active @endif"--}}
{{--                                                    data-variant-id="{{ $variant->id }}"--}}
{{--                                                    style="cursor:pointer; padding:8px 16px; border:1px solid #ddd; border-radius:4px; font-size:0.9em; transition:all 0.2s;">--}}
{{--                                                    {{ $variant->name }}--}}
{{--                                                </label>--}}
{{--                                            @endforeach--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                @else--}}
{{--                                    <div class="attribute-swatch">--}}
{{--                                        @foreach ($attributesForSwatch as $attribute)--}}
{{--                                            <div class="mb-3">--}}
{{--                                                <strong class="d-block mb-2">{{ $attribute->name }}:</strong>--}}
{{--                                                <div class="d-flex gap-2 flex-wrap">--}}
{{--                                                    @foreach ($attribute->options as $value)--}}
{{--                                                        <label class="attr-option" data-attr="{{ $attribute->name }}"--}}
{{--                                                            data-value="{{ $value }}"--}}
{{--                                                            style="cursor:pointer; padding:8px 16px; border:1px solid #ddd; border-radius:4px; font-size:0.9em; transition:all 0.2s;">--}}
{{--                                                            {{ $value }}--}}
{{--                                                        </label>--}}
{{--                                                    @endforeach--}}
{{--                                                </div>--}}
{{--                                            </div>--}}
{{--                                        @endforeach--}}

{{--                                        <div class="selected-combination mt-2 text-muted small">--}}
{{--                                            <span id="selected-info">Chọn: <span id="selected-text">Phiên bản đầu--}}
{{--                                                    tiên</span></span>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                @endif--}}
{{--                            </div>--}}

{{--                            --}}{{-- OPTIONS (ADD-ONS) --}}
{{--                            @if ($product->options->count())--}}
{{--                                <div class="product-options mt-3">--}}
{{--                                    @foreach ($product->options->unique('id') as $option)--}}
{{--                                        <div class="option-item mb-3">--}}
{{--                                            <label class="option-name">{{ $option->name }}</label>--}}

{{--                                            @php--}}
{{--                                                $type = $option->option_type;--}}
{{--                                                $values = $option->values;--}}
{{--                                                $basePrice = $selectedVariant->price ?? $product->price;--}}
{{--                                            @endphp--}}

{{--                                            @if ($type === 'Dropdown')--}}
{{--                                                <select name="option_{{ $option->id }}" class="form-select">--}}
{{--                                                    <option value="" data-affect-type="0" data-affect-value="0"--}}
{{--                                                        selected>Chọn 1 tùy chọn</option>--}}
{{--                                                    @foreach ($values as $value)--}}
{{--                                                        @php--}}
{{--                                                            $rawAffect = $value->affect_price;--}}
{{--                                                            $affectType = $value->affect_type;--}}
{{--                                                            $affectPrice =--}}
{{--                                                                $affectType == 1--}}
{{--                                                                    ? ($basePrice * $rawAffect) / 100--}}
{{--                                                                    : $rawAffect;--}}
{{--                                                            $affectLabel =--}}
{{--                                                                $affectType == 1--}}
{{--                                                                    ? "(+{$rawAffect}% / +" .--}}
{{--                                                                        number_format($affectPrice, 0, ',', '.') .--}}
{{--                                                                        '₫)'--}}
{{--                                                                    : '(+' .--}}
{{--                                                                        number_format($affectPrice, 0, ',', '.') .--}}
{{--                                                                        '₫)';--}}
{{--                                                        @endphp--}}
{{--                                                        <option value="{{ $value->id }}"--}}
{{--                                                            data-affect-type="{{ $affectType }}"--}}
{{--                                                            data-affect-value="{{ $rawAffect }}">--}}
{{--                                                            {{ $value->value }}--}}
{{--                                                            @if ($rawAffect > 0)--}}
{{--                                                                {{ $affectLabel }}--}}
{{--                                                            @endif--}}
{{--                                                        </option>--}}
{{--                                                    @endforeach--}}
{{--                                                </select>--}}
{{--                                            @elseif($type === 'Checkbox' || $type === 'Radio')--}}
{{--                                                <div class="option-values d-flex flex-column gap-2">--}}
{{--                                                    @foreach ($values as $value)--}}
{{--                                                        @php--}}
{{--                                                            $rawAffect = $value->affect_price;--}}
{{--                                                            $affectType = $value->affect_type;--}}
{{--                                                            $affectPrice =--}}
{{--                                                                $affectType == 1--}}
{{--                                                                    ? ($basePrice * $rawAffect) / 100--}}
{{--                                                                    : $rawAffect;--}}
{{--                                                            $affectLabel =--}}
{{--                                                                $affectType == 1--}}
{{--                                                                    ? "(+{$rawAffect}% / +" .--}}
{{--                                                                        number_format($affectPrice, 0, ',', '.') .--}}
{{--                                                                        '₫)'--}}
{{--                                                                    : '(+' .--}}
{{--                                                                        number_format($affectPrice, 0, ',', '.') .--}}
{{--                                                                        '₫)';--}}
{{--                                                        @endphp--}}
{{--                                                        <div class="form-check">--}}
{{--                                                            <input type="{{ strtolower($type) }}"--}}
{{--                                                                name="option_{{ $option->id }}{{ $type === 'Checkbox' ? '[]' : '' }}"--}}
{{--                                                                value="{{ $value->id }}" class="form-check-input"--}}
{{--                                                                id="opt_{{ $value->id }}"--}}
{{--                                                                data-affect-type="{{ $affectType }}"--}}
{{--                                                                data-affect-value="{{ $rawAffect }}">--}}
{{--                                                            <label class="form-check-label fw-bold"--}}
{{--                                                                for="opt_{{ $value->id }}">--}}
{{--                                                                {{ $value->value }}--}}
{{--                                                                @if ($rawAffect > 0)--}}
{{--                                                                    <span--}}
{{--                                                                        class="affect-label">{{ $affectLabel }}</span>--}}
{{--                                                                @endif--}}
{{--                                                            </label>--}}
{{--                                                        </div>--}}
{{--                                                    @endforeach--}}
{{--                                                </div>--}}
{{--                                            @endif--}}
{{--                                        </div>--}}
{{--                                    @endforeach--}}
{{--                                </div>--}}
{{--                            @endif--}}

{{--                            --}}{{-- TỒN KHO --}}
{{--                            <div class="number-items-available mb-3 mt-2">--}}
{{--                                <span class="text-success" id="stock-info">--}}
{{--                                    ({{ __(':number products available', ['number' => $selectedVariant->stock_quantity ?? $product->stock_quantity]) }})--}}
{{--                                </span>--}}
{{--                            </div>--}}

{{--                            --}}{{-- FORM THÊM GIỎ HÀNG --}}
{{--                            <form class="add-to-cart-form" method="POST" action="#">--}}
{{--                                @csrf--}}

{{--                                --}}{{-- DỮ LIỆU ẨN --}}
{{--                                <input type="hidden" name="product_id" class="hidden-product-id"--}}
{{--                                    value="{{ $product->id }}">--}}
{{--                                <input type="hidden" name="product_name" class="hidden-product-name"--}}
{{--                                    value="{{ BaseHelper::clean($product->name) }}">--}}
{{--                                <input type="hidden" name="variant_id" class="hidden-variant-id"--}}
{{--                                    value="{{ $selectedVariant->id ?? $product->id }}">--}}
{{--                                <input type="hidden" name="quantity" class="hidden-quantity" value="1">--}}

{{--                                <div class="ps-product__shopping d-flex gap-3">--}}
{{--                                    <figure class="mb-0">--}}
{{--                                        <figcaption class="mb-1 text-muted small">{{ __('Số lượng') }}</figcaption>--}}
{{--                                        <div class="form-group--number product__qty d-flex align-items-center">--}}
{{--                                            <button class="down btn btn-light btn-sm" type="button">-</button>--}}
{{--                                            <input class="form-control qty-input text-center" type="number"--}}
{{--                                                name="qty" value="1" min="1" max="999"--}}
{{--                                                step="1" style="width:100px; height:48px; font-weight:500;">--}}
{{--                                            <button class="up btn btn-light btn-sm" type="button">+</button>--}}
{{--                                        </div>--}}
{{--                                    </figure>--}}

{{--                                    --}}{{-- <button type="button" class="ps-btn ps-btn--outline" id="check-data-btn"--}}
{{--                                        style="height:48px;">--}}
{{--                                        Check dữ liệu gửi--}}
{{--                                    </button> --}}

{{--                                    <button class="ps-btn ps-btn--black" type="button">--}}
{{--                                        {{ __('Add to cart') }}--}}
{{--                                    </button>--}}
{{--                                    <button class="ps-btn" type="button">--}}
{{--                                        {{ __('Buy Now') }}--}}
{{--                                    </button>--}}

{{--                                    <div class="ps-product__actions">--}}
{{--                                        <a href="#" class="js-add-to-wishlist-button"><i--}}
{{--                                                class="icon-heart"></i></a>--}}
{{--                                        <a href="#" class="js-add-to-compare-button"><i--}}
{{--                                                class="icon-chart-bars"></i></a>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </form>--}}

{{--                            --}}{{-- SKU, DANH MỤC --}}
{{--                            <div class="ps-product__specification mt-4">--}}
{{--                                <p><strong>{{ __('SKU') }}:</strong>--}}
{{--                                    <span id="product-sku">{{ $selectedVariant->sku ?? $product->sku }}</span>--}}
{{--                                </p>--}}
{{--                                @if ($product->category)--}}
{{--                                    <p class="categories"><strong>{{ __('Category') }}:</strong>--}}
{{--                                        <a href="#">{{ $product->category->name }}</a>--}}
{{--                                    </p>--}}
{{--                                @endif--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}

{{--                    --}}{{-- TAB NỘI DUNG --}}
{{--                    <div class="ps-product__content ps-tab-root mt-5">--}}
{{--                        <ul class="ps-tab-list">--}}
{{--                            <li class="active">--}}
{{--                                <a href="#" data-target="tab-description"--}}
{{--                                    class="tab-link">{{ __('Description') }}</a>--}}
{{--                            </li>--}}
{{--                            @if ($product->specifications->count() > 0)--}}
{{--                                <li>--}}
{{--                                    <a href="#" data-target="tab-specification"--}}
{{--                                        class="tab-link">{{ __('Specification') }}</a>--}}
{{--                                </li>--}}
{{--                            @endif--}}
{{--                        </ul>--}}

{{--                        <div class="ps-tabs">--}}
{{--                            <div class="ps-tab active" id="tab-description">--}}
{{--                                <div class="ps-document ck-content">--}}
{{--                                    {!! BaseHelper::clean($product->description) !!}--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            @if ($product->specifications->count() > 0)--}}
{{--                                <div class="ps-tab" id="tab-specification">--}}
{{--                                    <div class="tp-product-details-additional-info">--}}
{{--                                        @include('plugins/productmanager::theme.product-specification', [--}}
{{--                                            'specifications' => $product->specifications,--}}
{{--                                        ])--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            @endif--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--</div>--}}

{{-- CSS --}}

{{-- CSS --}}
{{--<style>--}}
{{--    .ps-product__gallery img {--}}
{{--        max-height: 500px;--}}
{{--        object-fit: contain;--}}
{{--        width: 100%;--}}
{{--    }--}}

{{--    .ps-product__variants .item img {--}}
{{--        width: 80px;--}}
{{--        height: 80px;--}}
{{--        object-fit: cover;--}}
{{--    }--}}

{{--    .ps-product__price.sale del {--}}
{{--        color: #999;--}}
{{--        font-size: 0.9em;--}}
{{--    }--}}

{{--    .ps-product__price span {--}}
{{--        color: #e74c3c;--}}
{{--        font-weight: 400;--}}
{{--        font-size: 24px;--}}
{{--    }--}}

{{--    /* Phần variant */--}}
{{--    .pr_switch_wrap .d-flex {--}}
{{--        gap: 8px !important;--}}
{{--    }--}}

{{--    /* hoặc 10-12px nếu muốn rộng hơn */--}}
{{--    .variant-option {--}}
{{--        transition: all 0.2s;--}}
{{--    }--}}

{{--    .variant-option:hover {--}}
{{--        background: #f8f9fa;--}}
{{--    }--}}

{{--    .variant-option.active {--}}
{{--        background: #222 !important;--}}
{{--        color: white !important;--}}
{{--        border-color: #222 !important;--}}
{{--    }--}}

{{--    /* Kết thúc variant */--}}
{{--    /* tab nội dung */--}}
{{--    .ps-tab-list {--}}
{{--        border-bottom: 1px solid #eee;--}}
{{--        margin-bottom: 20px;--}}
{{--    }--}}

{{--    .ps-tab-list li {--}}
{{--        display: inline-block;--}}
{{--        margin-right: 30px;--}}
{{--    }--}}

{{--    .ps-tab-list a {--}}
{{--        padding: 10px 0;--}}
{{--        border-bottom: 2px solid transparent;--}}
{{--        color: #666;--}}
{{--        cursor: pointer--}}
{{--    }--}}

{{--    .ps-tab-list .active a {--}}
{{--        border-color: #222;--}}
{{--        color: #222;--}}
{{--        font-weight: bold;--}}
{{--    }--}}

{{--    .ps-tabs>div {--}}
{{--        display: none;--}}
{{--    }--}}

{{--    .ps-tabs>.active {--}}
{{--        display: block;--}}
{{--    }--}}



{{--    /* GHI ĐÈ CSS GỐC CỦA BOTBLE */--}}
{{--    .ps-product__shopping {--}}
{{--        display: flex;--}}
{{--        align-items: center;--}}
{{--        gap: 12px;--}}
{{--        margin-bottom: 0 !important;--}}
{{--    }--}}

{{--    .ps-product__shopping>* {--}}
{{--        margin-bottom: 0 !important;--}}
{{--    }--}}

{{--    .ps-product__shopping .form-group--number {--}}
{{--        margin-bottom: 0;--}}
{{--    }--}}

{{--    /* Đảm bảo nút và input cùng chiều cao */--}}
{{--    .ps-product__shopping .product__qty,--}}
{{--    .ps-product__shopping .add-to-cart-button {--}}
{{--        height: 36px;--}}
{{--    }--}}

{{--    /* Căn giữa dọc */--}}
{{--    .ps-product__shopping figure {--}}
{{--        margin: 0;--}}
{{--    }--}}

{{--    /* === TÙY CHỈNH KÍCH THƯỚC NÚT THÊM GIỎ HÀNG === */--}}
{{--    .ps-product__shopping .add-to-cart-button {--}}
{{--        height: 48px !important;--}}
{{--        /* Chiều cao */--}}
{{--        min-width: 50px !important;--}}
{{--        /* Chiều rộng tối thiểu */--}}
{{--        font-size: 16px !important;--}}
{{--        /* Cỡ chữ */--}}
{{--        font-weight: 600 !important;--}}
{{--        /* Độ đậm */--}}
{{--        border-radius: 6px !important;--}}
{{--        /* Bo góc */--}}
{{--        padding: 0 20px !important;--}}
{{--        display: flex !important;--}}
{{--        align-items: center !important;--}}
{{--        justify-content: center !important;--}}
{{--    }--}}

{{--    /* Đảm bảo input số lượng cùng chiều cao */--}}
{{--    .ps-product__shopping .product__qty,--}}
{{--    .ps-product__shopping .product__qty input,--}}
{{--    .ps-product__shopping .product__qty button {--}}
{{--        height: 48px !important;--}}
{{--    }--}}

{{--    /* Input số lượng rộng hơn */--}}
{{--    .ps-product__shopping .qty-input {--}}
{{--        width: 100px !important;--}}
{{--        font-weight: 500;--}}
{{--    }--}}

{{--    /* Option add ons */--}}
{{--    /* Option name in đậm */--}}
{{--    .option-name {--}}
{{--        display: block;--}}
{{--        font-weight: 400;--}}
{{--        margin-bottom: 6px;--}}
{{--        color: #333;--}}
{{--    }--}}

{{--    /* Các giá trị dọc, không nằm ngang */--}}
{{--    .option-values .form-check {--}}
{{--        display: block;--}}
{{--        /* mỗi giá trị 1 dòng */--}}
{{--        margin-bottom: 6px;--}}
{{--    }--}}

{{--    .option-values .form-check-input {--}}
{{--        margin-right: 8px;--}}
{{--        cursor: pointer;--}}
{{--    }--}}

{{--    /* Hover nhẹ */--}}
{{--    .option-values .form-check-label:hover {--}}
{{--        color: #111;--}}
{{--    }--}}
{{--</style>--}}


{{-- JS --}}
{{--<script>--}}
{{--    function changeMainImage(src) {--}}
{{--        const mainImg = document.querySelector('.ps-product__gallery .item:first-child img');--}}
{{--        const mainLink = document.querySelector('.ps-product__gallery .item:first-child a');--}}
{{--        if (mainImg) mainImg.src = src;--}}
{{--        if (mainLink) mainLink.href = src;--}}
{{--    }--}}

{{--    document.addEventListener('DOMContentLoaded', function() {--}}
{{--        const variantData = @json($variantData);--}}
{{--        const hasAttributes = @json($hasVariantAttributes);--}}
{{--        const priceEl = document.querySelector('#variant-price');--}}
{{--        const skuEl = document.getElementById('product-sku');--}}
{{--        const stockEl = document.querySelector('#stock-info');--}}
{{--        const mainImg = document.querySelector('.ps-product__gallery .item:first-child img');--}}
{{--        const mainLink = document.querySelector('.ps-product__gallery .item:first-child a');--}}
{{--        const selectedText = document.getElementById('selected-text');--}}
{{--        const variantIdInput = document.querySelector('.hidden-variant-id');--}}
{{--        const qtyInput = document.querySelector('.qty-input');--}}

{{--        let selectedAttrs = {};--}}
{{--        let currentBasePrice = parseFloat('{{ $selectedVariant->price ?? $product->price }}');--}}

{{--        // === CẬP NHẬT GIÁ + LABEL ===--}}
{{--        function updatePriceAndLabels() {--}}
{{--            let total = currentBasePrice;--}}

{{--            // Checkbox/Radio--}}
{{--            document.querySelectorAll('.option-values input:checked').forEach(el => {--}}
{{--                const type = parseInt(el.dataset.affectType);--}}
{{--                const value = parseFloat(el.dataset.affectValue);--}}
{{--                if (!isNaN(value) && value > 0) {--}}
{{--                    total += type === 1 ? Math.round(currentBasePrice * value / 100) : value;--}}
{{--                }--}}
{{--            });--}}

{{--            // Dropdown--}}
{{--            document.querySelectorAll('.product-options select').forEach(select => {--}}
{{--                const opt = select.options[select.selectedIndex];--}}
{{--                if (!opt || !opt.value) return;--}}
{{--                const type = parseInt(opt.dataset.affectType);--}}
{{--                const value = parseFloat(opt.dataset.affectValue);--}}
{{--                if (!isNaN(value) && value > 0) {--}}
{{--                    total += type === 1 ? Math.round(currentBasePrice * value / 100) : value;--}}
{{--                }--}}
{{--            });--}}

{{--            priceEl.textContent = Math.round(total).toLocaleString('vi-VN') + '₫';--}}
{{--        }--}}

{{--        // === CẬP NHẬT UI VARIANT ===--}}
{{--        function updateVariantUI(info) {--}}
{{--            if (!info) return;--}}
{{--            currentBasePrice = parseFloat(info.price) || 0;--}}
{{--            variantIdInput.value = info.id;--}}

{{--            skuEl.textContent = info.sku || '-';--}}
{{--            stockEl.textContent = info.stock > 0 ? `(${info.stock} products available)` : '(out of stock)';--}}
{{--            stockEl.className = info.stock > 0 ? 'text-success' : 'text-danger';--}}

{{--            if (info.thumbnail) {--}}
{{--                mainImg.src = info.thumbnail;--}}
{{--                mainLink.href = info.thumbnail;--}}
{{--            }--}}

{{--            if (hasAttributes && selectedText) {--}}
{{--                selectedText.textContent = Object.values(selectedAttrs).join(' - ') || 'Phiên bản';--}}
{{--            }--}}

{{--            updatePriceAndLabels();--}}
{{--        }--}}

{{--        // === XỬ LÝ VARIANT ===--}}
{{--        if (!hasAttributes) {--}}
{{--            document.querySelectorAll('.variant-option').forEach(el => {--}}
{{--                el.addEventListener('click', function() {--}}
{{--                    document.querySelectorAll('.variant-option').forEach(e => e.classList--}}
{{--                        .remove('active'));--}}
{{--                    this.classList.add('active');--}}
{{--                    updateVariantUI(variantData[this.dataset.variantId]);--}}
{{--                });--}}
{{--            });--}}
{{--            document.querySelector('.variant-option')?.click();--}}
{{--        } else {--}}
{{--            document.querySelectorAll('.attr-option').forEach(el => {--}}
{{--                el.addEventListener('click', function() {--}}
{{--                    const attr = this.dataset.attr;--}}
{{--                    const val = this.dataset.value;--}}
{{--                    document.querySelectorAll(`.attr-option[data-attr="${attr}"]`).forEach(--}}
{{--                        e => {--}}
{{--                            e.classList.remove('active');--}}
{{--                            e.style.background = '';--}}
{{--                            e.style.color = '';--}}
{{--                        });--}}
{{--                    this.classList.add('active');--}}
{{--                    this.style.background = '#222';--}}
{{--                    this.style.color = 'white';--}}
{{--                    selectedAttrs[attr] = val;--}}

{{--                    const matched = Object.values(variantData).find(v =>--}}
{{--                        JSON.stringify(v.attributes) === JSON.stringify(selectedAttrs)--}}
{{--                    );--}}
{{--                    updateVariantUI(matched || null);--}}
{{--                });--}}
{{--            });--}}
{{--            document.querySelectorAll('.attribute-swatch > div').forEach(g => g.querySelector('.attr-option')--}}
{{--                ?.click());--}}
{{--        }--}}

{{--        // === XỬ LÝ OPTION ===--}}
{{--        document.querySelectorAll('.product-options select, .option-values input').forEach(el => {--}}
{{--            el.addEventListener('change', updatePriceAndLabels);--}}
{{--        });--}}

{{--        // === KHỞI TẠO ===--}}
{{--        setTimeout(() => {--}}
{{--            const first = Object.values(variantData).find(v => v.stock > 0) || Object.values(--}}
{{--                variantData)[0];--}}
{{--            if (first) updateVariantUI(first);--}}
{{--        }, 100);--}}

{{--        // === TAB ===--}}
{{--        document.querySelectorAll('.tab-link').forEach(link => {--}}
{{--            link.addEventListener('click', e => {--}}
{{--                e.preventDefault();--}}
{{--                const target = link.getAttribute('data-target');--}}
{{--                document.querySelectorAll('.ps-tab-list li').forEach(li => li.classList.remove(--}}
{{--                    'active'));--}}
{{--                document.querySelectorAll('.ps-tabs > div').forEach(tab => tab.classList.remove(--}}
{{--                    'active'));--}}
{{--                link.parentElement.classList.add('active');--}}
{{--                document.getElementById(target)?.classList.add('active');--}}
{{--            });--}}
{{--        });--}}
{{--        if (window.location.hash) {--}}
{{--            setTimeout(() => document.querySelector(`[data-target="${window.location.hash.slice(1)}"]`)--}}
{{--                ?.click(), 100);--}}
{{--        }--}}

{{--        // === NÚT CHECK DỮ LIỆU (GIỐNG QUICK VIEW 100%) ===--}}
{{--        // document.getElementById('check-data-btn')?.addEventListener('click', function() {--}}
{{--        //     const data = {--}}
{{--        //         product_id: '{{ $product->id }}',--}}
{{--        //         product_name: '{{ BaseHelper::clean($product->name) }}',--}}
{{--        //         variant_id: null,--}}
{{--        //         variant_name: 'Sản phẩm gốc',--}}
{{--        //         attributes: {},--}}
{{--        //         options: {},--}}
{{--        //         base_price: currentBasePrice,--}}
{{--        //         final_price: 0,--}}
{{--        //         quantity: parseInt(qtyInput.value) || 1,--}}
{{--        //         stock_status: 'unknown',--}}
{{--        //         sku: skuEl.textContent.trim(),--}}
{{--        //         stock_text: stockEl.textContent.trim(),--}}
{{--        //         thumbnail: mainImg.src--}}
{{--        //     };--}}

{{--        //     let selectedVariant = null;--}}
{{--        //     if (hasAttributes && Object.keys(selectedAttrs).length > 0) {--}}
{{--        //         selectedVariant = Object.values(variantData).find(v =>--}}
{{--        //             JSON.stringify(v.attributes) === JSON.stringify(selectedAttrs)--}}
{{--        //         );--}}
{{--        //     } else if (!hasAttributes) {--}}
{{--        //         const active = document.querySelector('.variant-option.active');--}}
{{--        //         if (active) selectedVariant = variantData[active.dataset.variantId];--}}
{{--        //     }--}}
{{--        //     if (!selectedVariant) selectedVariant = Object.values(variantData).find(v => v.stock > 0);--}}

{{--        //     if (selectedVariant) {--}}
{{--        //         data.variant_id = selectedVariant.id;--}}
{{--        //         data.variant_name = selectedVariant.name || 'Không tên';--}}
{{--        //         data.attributes = selectedVariant.attributes || {};--}}
{{--        //         data.base_price = parseFloat(selectedVariant.price);--}}
{{--        //         data.sku = selectedVariant.sku;--}}
{{--        //         data.stock_status = selectedVariant.stock > 0 ? 'in_stock' : 'out_of_stock';--}}
{{--        //         data.thumbnail = selectedVariant.thumbnail || data.thumbnail;--}}
{{--        //     }--}}

{{--        //     let totalPrice = data.base_price;--}}

{{--        //     // DROPDOWN--}}
{{--        //     document.querySelectorAll('.product-options select').forEach(select => {--}}
{{--        //         const opt = select.options[select.selectedIndex];--}}
{{--        //         if (!opt || !opt.value) return;--}}
{{--        //         const price = parseFloat(opt.dataset.affectValue) || 0;--}}
{{--        //         const type = parseInt(opt.dataset.affectType) || 0;--}}
{{--        //         const group = select.closest('.option-item')?.querySelector('.option-name')--}}
{{--        //             ?.textContent.trim() || select.name;--}}
{{--        //         if (price > 0) {--}}
{{--        //             data.options[group] = {--}}
{{--        //                 value: opt.textContent.replace(/\s*\([^)]*\)/g, '').trim(),--}}
{{--        //                 affect_price: price,--}}
{{--        //                 affect_type: type--}}
{{--        //             };--}}
{{--        //             totalPrice += type === 1 ? Math.round(data.base_price * price / 100) :--}}
{{--        //             price;--}}
{{--        //         }--}}
{{--        //     });--}}

{{--        //     // CHECKBOX/RADIO--}}
{{--        //     document.querySelectorAll('.option-values input:checked').forEach(input => {--}}
{{--        //         const price = parseFloat(input.dataset.affectValue) || 0;--}}
{{--        //         const type = parseInt(input.dataset.affectType) || 0;--}}
{{--        //         const label = input.nextElementSibling?.textContent || '';--}}
{{--        //         const group = input.closest('.option-item')?.querySelector('.option-name')--}}
{{--        //             ?.textContent.trim() || input.name.replace('[]', '');--}}
{{--        //         if (price > 0) {--}}
{{--        //             if (!data.options[group]) data.options[group] = [];--}}
{{--        //             data.options[group].push({--}}
{{--        //                 value: label.replace(/\s*\([^)]*\)/g, '').trim(),--}}
{{--        //                 affect_price: price,--}}
{{--        //                 affect_type: type--}}
{{--        //             });--}}
{{--        //             totalPrice += type === 1 ? Math.round(data.base_price * price / 100) :--}}
{{--        //             price;--}}
{{--        //         }--}}
{{--        //     });--}}

{{--        //     data.final_price = Math.round(totalPrice);--}}

{{--        //     console.clear();--}}
{{--        //     console.log('%c DỮ LIỆU GỬI ĐI KHI ADD TO CART:',--}}
{{--        //         'color: #e74c3c; font-weight: bold; font-size: 14px;', data);--}}
{{--        //     alert(JSON.stringify(data, null, 2));--}}
{{--        // });--}}
{{--    });--}}
{{--</script>--}}


{{-- Breadcrumb --}}
{{-- {!! Theme::partial('breadcrumb') !!}--}}

<div class="ps-page--product">
    <div class="ps-container" id="app">
        <div class="ps-page__container">
            <div class="ps-page__left">
                <div class="ps-product--detail ps-product--fullwidth">
                    <div class="ps-product__header">

                        {{-- ẢNH SẢN PHẨM --}}
                        <div class="ps-product__thumbnail" data-vertical="true">
                            <figure>
                                <div class="ps-wrapper">
                                    <div class="ps-product__gallery" data-arrow="false">
                                        @if ($productImages->count() > 0)
                                            @foreach ($productImages as $img)
                                                <div class="item">
                                                    <a href="{{ asset('storage/' . ltrim($img->image_url, 'storage/')) }}">
                                                        <img src="{{ asset('storage/' . ltrim($img->image_url, 'storage/')) }}"
                                                             alt="{{ $product->name }}" />
                                                    </a>
                                                </div>
                                            @endforeach
                                        @elseif($product->thumbnail)
                                            <div class="item">
                                                <a href="{{ asset('storage/' . ltrim($product->thumbnail, 'storage/')) }}">
                                                    <img src="{{ asset('storage/' . ltrim($product->thumbnail, 'storage/')) }}"
                                                         alt="{{ $product->name }}" />
                                                </a>
                                            </div>
                                        @else
                                            <div class="item">
                                                <a href="https://via.placeholder.com/600x600/eee/999?text=No+Image">
                                                    <img src="https://via.placeholder.com/600x600/eee/999?text=No+Image"
                                                         alt="No Image" />
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </figure>

                            {{-- THUMBNAIL NHỎ --}}
                            <div class="ps-product__variants" data-item="4">
                                @if ($productImages->count() > 0)
                                    @foreach ($productImages as $img)
                                        <div class="item">
                                            <img src="{{ asset('storage/' . ltrim($img->image_url, 'storage/')) }}"
                                                 onclick="changeMainImage(this.src)"
                                                 style="cursor:pointer; width:80px; height:80px; object-fit:cover; border:2px solid transparent;"
                                                 onmouseover="this.style.borderColor='#ddd'"
                                                 onmouseout="this.style.borderColor='transparent'" />
                                        </div>
                                    @endforeach
                                @elseif($product->thumbnail)
                                    <div class="item">
                                        <img src="{{ asset('storage/' . ltrim($product->thumbnail, 'storage/')) }}"
                                             onclick="changeMainImage(this.src)"
                                             style="cursor:pointer; width:80px; height:80px; object-fit:cover; border:2px solid #ddd;" />
                                    </div>
                                @else
                                    <div class="item">
                                        <img src="https://via.placeholder.com/80x80/eee/999?text=No+Image"
                                             style="width:80px; height:80px; object-fit:cover; border:2px solid #ddd;" />
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- THÔNG TIN SẢN PHẨM --}}
                        <div class="ps-product__info">
                            <h1>{{ $product->name }}</h1>

                            <div class="ps-product__meta">
                                @if ($product->brand)
                                    <p>{{ __('Thương hiệu') }}: <a href="#">{{ $product->brand->name }}</a></p>
                                @endif
                            </div>

                            {{-- GIÁ --}}
                            <h4 class="ps-product__price">
                                <span id="variant-price">{{ number_format($selectedVariant->price ?? $product->price, 0, ',', '.') }}₫</span>
                            </h4>

                            {{-- MÔ TẢ NGẮN --}}
                            @if ($product->short_description)
                                <div class="ps-product__desc">
                                    <div class="ps-list--dot">
                                        {!! BaseHelper::clean($product->short_description) !!}
                                    </div>
                                </div>
                            @endif

                            {{-- TỒN KHO --}}
                            <div class="number-items-available mb-3 mt-2">
                                <span class="text-success" id="stock-info">
                                    ({{ __(':number products available', ['number' => $selectedVariant->stock_quantity ?? $product->stock_quantity]) }})
                                </span>
                            </div>

                            {{-- ========================================
                                 FORM THÊM GIỎ HÀNG - ĐÃ SỬA
                                 ======================================== --}}
                            {{-- <form class="add-to-cart-form" method="POST" action="#"> --}}
                                <form class="add-to-cart-form" method="POST" action="{{ route('public.cart.add-to-cart') }}" data-cart-url="{{ route('public.ajax.cart') }}">
                                @csrf
                                <input type="hidden" name="id" value="{{ $product->id }}">
                                    <input type="hidden" name="product_name" value="{{ $product->name }}">
                                    <input type="hidden" name="variant_name" value="{{ $selectedVariant->name ?? '' }}">

                                {{-- BIẾN THỂ - BÂY GIỜ Ở TRONG FORM --}}
                                <div class="variant-selection mt-3">
                                    @if (!$hasVariantAttributes)
                                        {{-- Variant không có attributes (chỉ tên) --}}
                                        <div class="pr_switch_wrap">
                                            <div class="d-flex gap-2 flex-wrap">
                                                @foreach ($product->variants as $variant)
                                                    <label class="variant-option @if ($loop->first) active @endif"
                                                           data-variant-id="{{ $variant->id }}"
                                                           style="cursor:pointer; padding:8px 16px; border:1px solid #ddd; border-radius:4px; font-size:0.9em; transition:all 0.2s;">
                                                        <input type="radio"
                                                               name="variant_id"
                                                               value="{{ $variant->id }}"
                                                               @if($loop->first) checked @endif
                                                               style="display:none;">
                                                        {{ $variant->name }}
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                    @else
                                        {{-- Variant có attributes (Size, Color...) --}}
                                        <div class="attribute-swatch">
                                            @foreach ($attributesForSwatch as $attribute)
                                                <div class="mb-3">
                                                    <strong class="d-block mb-2">{{ $attribute->name }}:</strong>
                                                    <div class="d-flex gap-2 flex-wrap">
                                                        @foreach ($attribute->options as $value)
                                                            <label class="attr-option"
                                                                   data-attr="{{ $attribute->name }}"
                                                                   data-value="{{ $value }}"
                                                                   style="cursor:pointer; padding:8px 16px; border:1px solid #ddd; border-radius:4px; font-size:0.9em; transition:all 0.2s;">
                                                                {{ $value }}
                                                            </label>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endforeach

                                            <div class="selected-combination mt-2 text-muted small">
                                                <span id="selected-info">Chọn: <span id="selected-text">Phiên bản đầu tiên</span></span>
                                            </div>

                                            {{-- Hidden input chứa variant_id được chọn --}}
                                            <input type="hidden" name="variant_id" class="hidden-variant-id" value="{{ $selectedVariant->id ?? '' }}">
                                        </div>
                                    @endif
                                </div>

                                {{-- OPTIONS (ADD-ONS) - BÂY GIỜ Ở TRONG FORM --}}
                                @if ($product->options->count())
                                    <div class="product-options mt-3">
                                        @foreach ($product->options->unique('id') as $option)
                                            <div class="option-item mb-3">
                                                <label class="option-name">{{ $option->name }}</label>

                                                @php
                                                    $type = $option->option_type;
                                                    $values = $option->values;
                                                    $basePrice = $selectedVariant->price ?? $product->price;
                                                @endphp

                                                @if ($type === 'Dropdown')
                                                    <select name="options[{{ $option->id }}]" class="form-select">
                                                        <option value="" data-affect-type="0" data-affect-value="0" selected>Chọn 1 tùy chọn</option>
                                                        @foreach ($values as $value)
                                                            @php
                                                                $rawAffect = $value->affect_price;
                                                                $affectType = $value->affect_type;
                                                                $affectPrice = $affectType == 1
                                                                    ? ($basePrice * $rawAffect) / 100
                                                                    : $rawAffect;
                                                                $affectLabel = $affectType == 1
                                                                    ? "(+{$rawAffect}% / +" . number_format($affectPrice, 0, ',', '.') . '₫)'
                                                                    : '(+' . number_format($affectPrice, 0, ',', '.') . '₫)';
                                                            @endphp
                                                            <option value="{{ $value->id }}"
                                                                    data-affect-type="{{ $affectType }}"
                                                                    data-affect-value="{{ $rawAffect }}">
                                                                {{ $value->value }}
                                                                @if ($rawAffect > 0)
                                                                    {{ $affectLabel }}
                                                                @endif
                                                            </option>
                                                        @endforeach
                                                    </select>

                                                @elseif($type === 'Checkbox' || $type === 'Radio')
                                                    <div class="option-values d-flex flex-column gap-2">
                                                        @foreach ($values as $value)
                                                            @php
                                                                $rawAffect = $value->affect_price;
                                                                $affectType = $value->affect_type;
                                                                $affectPrice = $affectType == 1
                                                                    ? ($basePrice * $rawAffect) / 100
                                                                    : $rawAffect;
                                                                $affectLabel = $affectType == 1
                                                                    ? "(+{$rawAffect}% / +" . number_format($affectPrice, 0, ',', '.') . '₫)'
                                                                    : '(+' . number_format($affectPrice, 0, ',', '.') . '₫)';
                                                            @endphp
                                                            <div class="form-check">
                                                                <input type="{{ strtolower($type) }}"
                                                                       name="options[{{ $option->id }}]{{ $type === 'Checkbox' ? '[]' : '' }}"
                                                                       value="{{ $value->id }}"
                                                                       class="form-check-input"
                                                                       id="opt_{{ $value->id }}"
                                                                       data-affect-type="{{ $affectType }}"
                                                                       data-affect-value="{{ $rawAffect }}">
                                                                <label class="form-check-label fw-bold" for="opt_{{ $value->id }}">
                                                                    {{ $value->value }}
                                                                    @if ($rawAffect > 0)
                                                                        <span class="affect-label">{{ $affectLabel }}</span>
                                                                    @endif
                                                                </label>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @endif

                                {{-- NÚT HÀNH ĐỘNG --}}
                                <div class="ps-product__shopping d-flex gap-3 mt-3">
                                    <figure class="mb-0">
                                        <figcaption class="mb-1 text-muted small">{{ __('Số lượng') }}</figcaption>
                                        <div class="form-group--number product__qty d-flex align-items-center">
                                            <button class="down btn btn-light btn-sm" type="button">-</button>
                                            <input class="form-control qty-input text-center"
                                                   type="number"
                                                   name="qty"
                                                   value="1"
                                                   min="1"
                                                   max="999"
                                                   step="1"
                                                   style="width:100px; height:48px; font-weight:500;">
                                            <button class="up btn btn-light btn-sm" type="button">+</button>
                                        </div>
                                    </figure>

                                    {{-- NÚT ADD TO CART - ĐÃ SỬA type="submit" --}}
                                    <button class="ps-btn ps-btn--black add-to-cart-button"
                                            type="submit"
                                            name="add_to_cart"
                                            value="1"
                                            @if(($selectedVariant->stock_quantity ?? $product->stock_quantity) < 1) disabled @endif>
                                        {{ __('Add to cart') }}
                                    </button>

                                    {{-- NÚT BUY NOW - ĐÃ SỬA type="submit" --}}
                                    <button class="ps-btn add-to-cart-button"
                                            type="submit"
                                            name="checkout"
                                            value="1"
                                            @if(($selectedVariant->stock_quantity ?? $product->stock_quantity) < 1) disabled @endif>
                                        {{ __('Buy Now') }}
                                    </button>

                                    {{-- WISHLIST & COMPARE (VẪN DÙNG AJAX NHƯ CŨ) --}}
                                    <div class="ps-product__actions">
                                        <a href="#" class="js-add-to-wishlist-button">
                                            <i class="icon-heart"></i>
                                        </a>
                                        <a href="#" class="js-add-to-compare-button">
                                            <i class="icon-chart-bars"></i>
                                        </a>
                                    </div>
                                </div>
                            </form>
                            {{-- KẾT THÚC FORM --}}

                            {{-- SKU, DANH MỤC --}}
                            <div class="ps-product__specification mt-4">
                                <p><strong>{{ __('SKU') }}:</strong>
                                    <span id="product-sku">{{ $selectedVariant->sku ?? $product->sku }}</span>
                                </p>
                                @if ($product->category)
                                    <p class="categories"><strong>{{ __('Category') }}:</strong>
                                        <a href="#">{{ $product->category->name }}</a>
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- TAB NỘI DUNG --}}
                    <div class="ps-product__content ps-tab-root mt-5">
                        <ul class="ps-tab-list">
                            <li class="active">
                                <a href="#" data-target="tab-description" class="tab-link">{{ __('Description') }}</a>
                            </li>
                            @if ($product->specifications->count() > 0)
                                <li>
                                    <a href="#" data-target="tab-specification" class="tab-link">{{ __('Specification') }}</a>
                                </li>
                            @endif
                        </ul>

                        <div class="ps-tabs">
                            <div class="ps-tab active" id="tab-description">
                                <div class="ps-document ck-content">
                                    {!! BaseHelper::clean($product->description) !!}
                                </div>
                            </div>
                            @if ($product->specifications->count() > 0)
                                <div class="ps-tab" id="tab-specification">
                                    <div class="tp-product-details-additional-info">
                                        @include('plugins/productmanager::theme.product-specification', [
                                            'specifications' => $product->specifications,
                                        ])
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- CSS --}}
<style>
    .ps-product__gallery img {
        max-height: 500px;
        object-fit: contain;
        width: 100%;
    }

    .ps-product__variants .item img {
        width: 80px;
        height: 80px;
        object-fit: cover;
    }

    .ps-product__price.sale del {
        color: #999;
        font-size: 0.9em;
    }

    .ps-product__price span {
        color: #e74c3c;
        font-weight: 400;
        font-size: 24px;
    }

    /* Phần variant */
    .pr_switch_wrap .d-flex {
        gap: 8px !important;
    }

    .variant-option {
        transition: all 0.2s;
    }

    .variant-option:hover {
        background: #f8f9fa;
    }

    .variant-option.active {
        background: #222 !important;
        color: white !important;
        border-color: #222 !important;
    }

    /* Tab nội dung */
    .ps-tab-list {
        border-bottom: 1px solid #eee;
        margin-bottom: 20px;
    }

    .ps-tab-list li {
        display: inline-block;
        margin-right: 30px;
    }

    .ps-tab-list a {
        padding: 10px 0;
        border-bottom: 2px solid transparent;
        color: #666;
        cursor: pointer
    }

    .ps-tab-list .active a {
        border-color: #222;
        color: #222;
        font-weight: bold;
    }

    .ps-tabs>div {
        display: none;
    }

    .ps-tabs>.active {
        display: block;
    }

    /* Shopping section */
    .ps-product__shopping {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 0 !important;
    }

    .ps-product__shopping>* {
        margin-bottom: 0 !important;
    }

    .ps-product__shopping .form-group--number {
        margin-bottom: 0;
    }

    .ps-product__shopping .add-to-cart-button {
        height: 48px !important;
        min-width: 50px !important;
        font-size: 16px !important;
        font-weight: 600 !important;
        border-radius: 6px !important;
        padding: 0 20px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
    }

    .ps-product__shopping .product__qty,
    .ps-product__shopping .product__qty input,
    .ps-product__shopping .product__qty button {
        height: 48px !important;
    }

    .ps-product__shopping .qty-input {
        width: 100px !important;
        font-weight: 500;
    }

    .ps-product__shopping figure {
        margin: 0;
    }

    /* Option styles */
    .option-name {
        display: block;
        font-weight: 400;
        margin-bottom: 6px;
        color: #333;
    }

    .option-values .form-check {
        display: block;
        margin-bottom: 6px;
    }

    .option-values .form-check-input {
        margin-right: 8px;
        cursor: pointer;
    }

    .option-values .form-check-label:hover {
        color: #111;
    }
</style>

{{-- JS --}}
<script>
    function changeMainImage(src) {
        const mainImg = document.querySelector('.ps-product__gallery .item:first-child img');
        const mainLink = document.querySelector('.ps-product__gallery .item:first-child a');
        if (mainImg) mainImg.src = src;
        if (mainLink) mainLink.href = src;
    }

    document.addEventListener('DOMContentLoaded', function() {
        const variantData = @json($variantData);
        const hasAttributes = @json($hasVariantAttributes);
        const priceEl = document.querySelector('#variant-price');
        const skuEl = document.getElementById('product-sku');
        const stockEl = document.querySelector('#stock-info');
        const mainImg = document.querySelector('.ps-product__gallery .item:first-child img');
        const mainLink = document.querySelector('.ps-product__gallery .item:first-child a');
        const selectedText = document.getElementById('selected-text');
        const variantIdInput = document.querySelector('.hidden-variant-id');
        const qtyInput = document.querySelector('.qty-input');
        const upBtn = document.querySelector('.up');
        const downBtn = document.querySelector('.down');

        let selectedAttrs = {};
        let currentBasePrice = parseFloat('{{ $selectedVariant->price ?? $product->price }}');

        // === NÚT TĂNG/GIẢM SỐ LƯỢNG ===
        upBtn?.addEventListener('click', () => {
            qtyInput.value = parseInt(qtyInput.value) + 1;
        });

        downBtn?.addEventListener('click', () => {
            if (parseInt(qtyInput.value) > 1) {
                qtyInput.value = parseInt(qtyInput.value) - 1;
            }
        });

        // === CẬP NHẬT GIÁ + LABEL ===
        function updatePriceAndLabels() {
            let total = currentBasePrice;

            // Checkbox/Radio
            document.querySelectorAll('.option-values input:checked').forEach(el => {
                const type = parseInt(el.dataset.affectType);
                const value = parseFloat(el.dataset.affectValue);
                if (!isNaN(value) && value > 0) {
                    total += type === 1 ? Math.round(currentBasePrice * value / 100) : value;
                }
            });

            // Dropdown
            document.querySelectorAll('.product-options select').forEach(select => {
                const opt = select.options[select.selectedIndex];
                if (!opt || !opt.value) return;
                const type = parseInt(opt.dataset.affectType);
                const value = parseFloat(opt.dataset.affectValue);
                if (!isNaN(value) && value > 0) {
                    total += type === 1 ? Math.round(currentBasePrice * value / 100) : value;
                }
            });

            priceEl.textContent = Math.round(total).toLocaleString('vi-VN') + '₫';
        }

        // === CẬP NHẬT UI VARIANT ===
        function updateVariantUI(info) {
            if (!info) return;
            currentBasePrice = parseFloat(info.price) || 0;

            if (variantIdInput) {
                variantIdInput.value = info.id;
            }

            skuEl.textContent = info.sku || '-';
            stockEl.textContent = info.stock > 0 ? `(${info.stock} products available)` : '(out of stock)';
            stockEl.className = info.stock > 0 ? 'text-success' : 'text-danger';

            if (info.thumbnail) {
                mainImg.src = info.thumbnail;
                mainLink.href = info.thumbnail;
            }

            if (hasAttributes && selectedText) {
                selectedText.textContent = Object.values(selectedAttrs).join(' - ') || 'Phiên bản';
            }

            updatePriceAndLabels();
        }

        // === XỬ LÝ VARIANT ===
        if (!hasAttributes) {
            // Variant không có attributes
            document.querySelectorAll('.variant-option').forEach(el => {
                el.addEventListener('click', function() {
                    document.querySelectorAll('.variant-option').forEach(e => e.classList.remove('active'));
                    this.classList.add('active');
                    this.querySelector('input[type="radio"]').checked = true;
                    updateVariantUI(variantData[this.dataset.variantId]);
                });
            });
            document.querySelector('.variant-option')?.click();
        } else {
            // Variant có attributes
            document.querySelectorAll('.attr-option').forEach(el => {
                el.addEventListener('click', function() {
                    const attr = this.dataset.attr;
                    const val = this.dataset.value;

                    document.querySelectorAll(`.attr-option[data-attr="${attr}"]`).forEach(e => {
                        e.classList.remove('active');
                        e.style.background = '';
                        e.style.color = '';
                    });

                    this.classList.add('active');
                    this.style.background = '#222';
                    this.style.color = 'white';
                    selectedAttrs[attr] = val;

                    const matched = Object.values(variantData).find(v =>
                        JSON.stringify(v.attributes) === JSON.stringify(selectedAttrs)
                    );
                    updateVariantUI(matched || null);
                });
            });

            document.querySelectorAll('.attribute-swatch > div').forEach(g => g.querySelector('.attr-option')?.click());
        }

        // === XỬ LÝ OPTION ===
        document.querySelectorAll('.product-options select, .option-values input').forEach(el => {
            el.addEventListener('change', updatePriceAndLabels);
        });

        // === KHỞI TẠO ===
        setTimeout(() => {
            const first = Object.values(variantData).find(v => v.stock > 0) || Object.values(variantData)[0];
            if (first) updateVariantUI(first);
        }, 100);

        // === TAB ===
        document.querySelectorAll('.tab-link').forEach(link => {
            link.addEventListener('click', e => {
                e.preventDefault();
                const target = link.getAttribute('data-target');
                document.querySelectorAll('.ps-tab-list li').forEach(li => li.classList.remove('active'));
                document.querySelectorAll('.ps-tabs > div').forEach(tab => tab.classList.remove('active'));
                link.parentElement.classList.add('active');
                document.getElementById(target)?.classList.add('active');
            });
        });

        if (window.location.hash) {
            setTimeout(() => document.querySelector(`[data-target="${window.location.hash.slice(1)}"]`)?.click(), 100);
        }
    });
</script>
