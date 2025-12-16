{{-- Merge Filter --}}
<div class="ps-page--shop">
    <div class="ps-container">
        <div class="ps-layout--shop">
            {{--             Cột bên trái: Bộ lọc --}}
            <div class="ps-layout__left">
                <div class="ps-layout__left-container">

                    {{--                     Lọc theo danh mục --}}
                    {{-- <aside class="widget widget_shop">
                        <h4 class="widget-title">{{ __('Danh mục') }}</h4>
                        <ul class="ps-list--categories">
                            @foreach ($categories as $category)
                                <li>
                                    <a href="{{ route('public.products', array_merge(request()->query(), ['category' => $category->slug])) }}"
                                        style="{{ request()->get('category') === $category->slug ? 'font-weight: bold;' : '' }}">
                                        {{ $category->name }}
                                    </a>


                                </li>
                            @endforeach
                        </ul>
                    </aside> --}}

                    <aside class="widget widget_shop">
                        <h4 class="widget-title">{{ __('Danh mục') }}</h4>
                        <ul class="ps-list--categories">
                            {{-- Mục "Tất cả" --}}
                            <li>
                                @php
                                    $params = request()->query();
                                    unset($params['category']); // Xóa bộ lọc category nếu có
                                @endphp
                                <a href="{{ route('public.products', $params) }}"
                                    style="{{ request()->has('category') ? '' : 'font-weight: bold; color: #007bff;' }}">
                                    Tất cả
                                </a>
                            </li>

                            {{-- Danh mục thật --}}
                            @foreach ($categories as $category)
                                @php
                                    $currentCategory = request()->get('category');
                                    $params = request()->query();
                                    $params['category'] = $category->slug;
                                @endphp

                                <li>
                                    <a href="{{ route('public.products', $params) }}"
                                        style="{{ $currentCategory === $category->slug ? 'font-weight: bold; color: #007bff;' : '' }}">
                                        {{ $category->name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </aside>



                    {{--                     Lọc theo hãng --}}
                    <aside class="widget widget_shop">
                        <h4 class="widget-title">{{ __('Hãng sản xuất') }}</h4>
                        <ul class="ps-list--brands">
                            @foreach ($brands as $brand)
                                <li style="margin-bottom: 6px;">
                                    <label style="display: flex; align-items: center; gap: 6px; cursor: pointer;">
                                        {{-- <input type="checkbox"
                                               onchange="applyFilter({ brand: '{{ $brand->slug }}' })"
                                            {{ request()->get('brand') === $brand->slug ? 'checked' : '' }}> --}}
                                        <input type="checkbox" class="brand-checkbox" value="{{ $brand->slug }}"
                                            {{ in_array($brand->slug, (array) request()->get('brand', [])) ? 'checked' : '' }}>

                                        <span>{{ $brand->name }}</span>
                                    </label>
                                </li>
                            @endforeach
                        </ul>
                    </aside>

                    {{--                     Lọc theo giá --}}
                    @if ($maxFilterPrice ?? 10000000)
                        <aside class="widget widget_shop">
                            <h4 class="widget-title">{{ __('Khoảng giá') }}</h4>
                            <div class="widget__content nonlinear-wrapper">
                                <div class="nonlinear" data-min="0" data-max="{{ $maxFilterPrice ?? 10000000 }}">
                                </div>

                                <div class="ps-slider__meta mt-3">
                                    <input class="product-filter-item product-filter-item-price-0" name="min"
                                        value="{{ request()->input('min', 0) }}" type="hidden">
                                    <input class="product-filter-item product-filter-item-price-1" name="max"
                                        value="{{ request()->input('max', $maxFilterPrice ?? 10000000) }}"
                                        type="hidden">

                                    <span class="ps-slider__value">
                                        <span class="ps-slider__min"></span> ₫
                                    </span>
                                    &nbsp;—&nbsp;
                                    <span class="ps-slider__value">
                                        <span class="ps-slider__max"></span> ₫
                                    </span>
                                </div>
                            </div>
                        </aside>
                    @endif

                    {{--                     Lọc theo thuộc tính --}}
                    {{-- <aside class="widget widget_shop">
                        @foreach ($attributes as $attribute)
                            <div class="ps-widget__content mb-3"
                                style="border-bottom: 1px solid #ccc; padding-bottom: 10px; margin-bottom: 10px; {{ $loop->last ? 'border-bottom:none;' : '' }}">
                                <h4 class="widget-title" style="font-size: 15px;">{{ $attribute->name }}</h4>

                                <ul class="ps-list--attribute" style="list-style: none; padding-left: 0; margin: 0;">
                                    @foreach ($attribute->values as $value)
                                        <li style="margin-bottom: 5px;">
                                            <label
                                                style="display: flex; align-items: center; gap: 6px; cursor: pointer;">
                                                <input type="checkbox"
                                                    onchange="applyFilter({ 'attribute[{{ $attribute->id }}]': '{{ $value->value }}' })"
                                                    {{ request()->input('attribute.' . $attribute->id) === $value->value ? 'checked' : '' }}>
                                                <span>{{ $value->value }}</span>
                                            </label>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </aside> --}}

                    {{-- Lọc theo thuộc tính --}}
                    <aside class="widget widget_shop">
                        @foreach ($attributes as $attribute)
                            <div class="ps-widget__content mb-3"
                                style="border-bottom: 1px solid #ccc; padding-bottom: 10px; margin-bottom: 10px; {{ $loop->last ? 'border-bottom:none;' : '' }}">
                                <h4 class="widget-title" style="font-size: 15px;">{{ $attribute->name }}</h4>

                                <ul class="ps-list--attribute" style="list-style: none; padding-left: 0; margin: 0;">
                                    @foreach ($attribute->values as $value)
                                        <li style="margin-bottom: 5px;">
                                            <label
                                                style="display: flex; align-items: center; gap: 6px; cursor: pointer;">
                                                <input type="checkbox" class="attribute-checkbox"
                                                    data-attribute-id="{{ $attribute->id }}"
                                                    value="{{ $value->value }}"
                                                    {{ in_array($value->value, (array) request()->input('attribute.' . $attribute->id, [])) ? 'checked' : '' }}>
                                                <span>{{ $value->value }}</span>
                                            </label>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </aside>


                </div>
            </div>

            {{--             Cột bên phải: Danh sách sản phẩm --}}
            {{-- <div class="ps-layout__right">
                <div class="ps-section__header mb-30 d-flex justify-content-between align-items-center">
                    <h3>{{ __('Tất cả sản phẩm') }}</h3>
                </div>

                <div class="ps-section__content">
                    @if ($products->count() > 0)
                        <div class="ps-products-list row">
                            @foreach ($products as $product)
                                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-30">
                                    <div class="ps-product">
                                        {!! Theme::partial('product-item', compact('product')) !!}
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-4">
                            {!! $products->appends(request()->query())->links() !!}
                        </div>
                    @else
                        <p>{{ __('Không có sản phẩm nào.') }}</p>
                    @endif
                </div>
            </div> --}}

            <div class="ps-layout__right">
                <div class="ps-shopping ps-tab-root">
                    {{-- Thanh điều khiển phía trên --}}
                    <div class="bg-light py-2 mb-3">
                        <div class="container-fluid">
                            <div class="row align-items-center">
                                {{-- Nút filter (hiện trên mobile) --}}
                                <div class="col-12 col-sm-6 col-md-3 d-xl-none px-2 px-sm-3">
                                    <div class="header__filter d-xl-none mx-auto mb-3 mb-sm-0">
                                        <button id="products-filter-sidebar" type="button">
                                            <i class="icon-equalizer"></i>
                                            <span class="ml-2">{{ __('Lọc') }}</span>
                                        </button>
                                    </div>
                                </div>

                                {{-- Số lượng sản phẩm --}}
                                <div class="col-12 col-md-3 col-xl-6 d-none d-md-block">
                                    <div class="products-found pt-3">
                                        <strong id="products-count">{{ $products->total() }}</strong>
                                        <span class="ml-1">{{ __('Sản phẩm được tìm thấy') }}</span>
                                    </div>
                                </div>

                                {{-- Sort + Grid/List --}}
                                <div class="col-12 col-sm-6 px-2 px-sm-3">
                                    <div
                                        class="d-flex justify-content-center justify-content-sm-end align-items-center">
                                        {{-- Gọi view sort --}}
                                        @include(Theme::getThemeNamespace() . '::views.ecommerce.includes.sort')

                                        {{-- Grid / List view --}}
                                        <div class="ps-shopping__view ml-2">
                                            <ul class="products-layout mb-0 p-0 d-flex">
                                                <li @if (request()->get('layout') != 'list') class="active" @endif>
                                                    <a href="?layout=grid" data-layout="grid">
                                                        <i class="icon-grid"></i>
                                                    </a>
                                                </li>
                                                <li @if (request()->get('layout') == 'list') class="active" @endif>
                                                    <a href="?layout=list" data-layout="list">
                                                        <i class="icon-list4"></i>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Danh sách sản phẩm --}}
                    {{-- <div class="ps-tabs ps-products-listing">
            <div class="ps-section__content">
                @if ($products->count() > 0)
                    <div class="ps-products-list row @if (request()->get('layout') == 'list') list-view @endif">
                        @foreach ($products as $product)
                            <div class="@if (request()->get('layout') == 'list') col-12 @else col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-30 @endif">
                                <div class="ps-product">
                                    {!! Theme::partial('product-item', compact('product')) !!}
                                </div>
                            </div>
                        @endforeach
                    </div> --}}

                    {{-- Phân trang --}}
                    {{-- <div class="mt-4">
                        {!! $products->appends(request()->query())->links() !!}
                    </div>
                @else
                    <p>{{ __('Không có sản phẩm nào.') }}</p>
                @endif
            </div>
        </div> --}}
                    <div class="ps-tabs ps-products-listing">
                        <div class="ps-section__content">
                            @include(Theme::getThemeNamespace('views.ecommerce.includes.product-items'))
                        </div>
                    </div>


                </div>
            </div>

        </div>
    </div>
</div>


<style>
    .ps-list--categories,
    .ps-list--brands,
    .ps-list--attribute {
        max-height: 200px;
        /* bạn chỉnh tùy ý: 150–250px */
        overflow-y: auto;
        padding-right: 5px;
        /* tránh che chữ khi có scrollbar */
        scrollbar-width: thin;
    }

    .ps-list--categories::-webkit-scrollbar,
    .ps-list--brands::-webkit-scrollbar,
    .ps-list--attribute::-webkit-scrollbar {
        width: 6px;
    }

    .ps-list--categories::-webkit-scrollbar-thumb,
    .ps-list--brands::-webkit-scrollbar-thumb,
    .ps-list--attribute::-webkit-scrollbar-thumb {
        background: #ccc;
        border-radius: 4px;
    }

    .widget_shop:last-of-type {
        max-height: 400px;
        overflow-y: auto;
        padding-right: 5px;
        scrollbar-width: thin;
    }

    .widget_shop:last-of-type::-webkit-scrollbar {
        width: 6px;
    }

    .widget_shop:last-of-type::-webkit-scrollbar-thumb {
        background: #ccc;
        border-radius: 4px;
    }
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/noUiSlider/15.7.1/nouislider.min.js"></script>



<script>
    document.addEventListener("DOMContentLoaded", function() {
        // --- Slider giá ---
        const slider = document.querySelector('.nonlinear');
        if (slider) {
            const minInput = document.querySelector('.product-filter-item-price-0');
            const maxInput = document.querySelector('.product-filter-item-price-1');
            const minDisplay = document.querySelector('.ps-slider__min');
            const maxDisplay = document.querySelector('.ps-slider__max');

            const minVal = parseInt(slider.dataset.min);
            const maxVal = parseInt(slider.dataset.max);
            const startMin = parseInt(minInput.value) || minVal;
            const startMax = parseInt(maxInput.value) || maxVal;

            noUiSlider.create(slider, {
                start: [startMin, startMax],
                connect: true,
                range: {
                    'min': minVal,
                    'max': maxVal
                },
                step: 50000,
                tooltips: false
            });

            slider.noUiSlider.on('update', function(values) {
                const min = Math.round(values[0]);
                const max = Math.round(values[1]);
                minDisplay.textContent = min.toLocaleString('vi-VN');
                maxDisplay.textContent = max.toLocaleString('vi-VN');
                minInput.value = min;
                maxInput.value = max;
            });

            slider.noUiSlider.on('change', function() {
                updateUrlParam('min', minInput.value);
                updateUrlParam('max', maxInput.value);
                triggerAjax();
            });
        }

        // --- Checkbox brand ---
        document.querySelectorAll('.brand-checkbox').forEach(cb => {
            cb.addEventListener('change', function() {
                const selected = Array.from(document.querySelectorAll(
                    '.brand-checkbox:checked')).map(b => b.value);
                updateUrlParam('brand[]', selected.length ? selected : null);
                triggerAjax();
            });
        });

        // --- Checkbox attributes ---
        document.querySelectorAll('.attribute-checkbox').forEach(cb => {
            cb.addEventListener('change', function() {
                const attrId = this.dataset.attributeId;
                const key = `attribute[${attrId}][]`;

                const url = new URL(window.location.href);
                let current = url.searchParams.getAll(key);

                if (this.checked) {
                    if (!current.includes(this.value)) current.push(this.value);
                } else {
                    current = current.filter(v => v !== this.value);
                }

                url.searchParams.delete(key);
                current.forEach(v => url.searchParams.append(key, v));

                window.history.replaceState({}, '', url); // cập nhật URL ngay
                triggerAjax(); // gọi AJAX sau
            });
        });

        // --- Tick checkbox attributes theo URL khi load trang ---
        const url = new URL(window.location.href);
        url.searchParams.forEach((value, key) => {
            const match = key.match(/^attribute\[(\d+)\]$/);
            if (match) {
                const attrId = match[1];
                const checkboxes = document.querySelectorAll(
                    `.attribute-checkbox[data-attribute-id="${attrId}"]`);
                checkboxes.forEach(cb => {
                    if (cb.value === value) cb.checked = true;
                });
            }
        });

        // --- Hàm helper ---
        function updateUrlParam(key, value) {
            const url = new URL(window.location.href);
            if (Array.isArray(value)) {
                url.searchParams.delete(key);
                value.forEach(v => {
                    if (v !== null && v !== '') url.searchParams.append(key, v);
                });
            } else {
                if (value === null || value === '' || value === false) url.searchParams.delete(key);
                else url.searchParams.set(key, value);
            }
            window.history.replaceState({}, '', url);
        }

        // let ajaxTimer;

        // function triggerAjax() {
        //     clearTimeout(ajaxTimer);
        //     ajaxTimer = setTimeout(() => {
        //         const url = window.location.href;
        //         fetch(url, {
        //                 headers: {
        //                     'X-Requested-With': 'XMLHttpRequest'
        //                 }
        //             })
        //             .then(res => res.text())
        //             .then(html => {
        //                 const parser = new DOMParser();
        //                 const doc = parser.parseFromString(html, 'text/html');
        //                 const newContent = doc.querySelector('.ps-section__content');
        //                 if (newContent) document.querySelector('.ps-section__content').innerHTML =
        //                     newContent.innerHTML;
        //             });
        //     }, 250); // debounce 250ms, tránh gọi nhiều AJAX
        // }

        let ajaxTimer;

        function triggerAjax() {
            clearTimeout(ajaxTimer);
            ajaxTimer = setTimeout(() => {
                const url = window.location.href;
                fetch(url, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(res => res.text())
                    .then(html => {
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(html, 'text/html');
                        const newContent = doc.querySelector('.ps-section__content');

                        // --- Cập nhật danh sách sản phẩm ---
                        if (newContent) {
                            document.querySelector('.ps-section__content').innerHTML = newContent
                                .innerHTML;
                        }

                        // 🟢 Cập nhật số lượng sản phẩm tìm thấy
                        const newCount = doc.querySelector('#products-count');
                        if (newCount) {
                            const oldCount = document.querySelector('#products-count');
                            if (oldCount) oldCount.textContent = newCount.textContent;
                        }

                        // 🟢 (tuỳ chọn) Cập nhật phân trang nếu bạn có phần .ps-pagination
                        const newPagination = doc.querySelector('.ps-pagination');
                        if (newPagination) {
                            const oldPagination = document.querySelector('.ps-pagination');
                            if (oldPagination) oldPagination.innerHTML = newPagination.innerHTML;
                        }
                    });
            }, 250); // debounce 250ms, tránh gọi nhiều AJAX
        }


    });
</script>
