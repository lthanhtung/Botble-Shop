{{-- Merge Filter --}}
<div class="ps-page--shop">
    <div class="ps-container">
        <div class="ps-layout--shop">
            {{--             Cột bên trái: Bộ lọc --}}
            <div class="ps-layout__left">
                <div class="ps-layout__left-container">

                    {{--                     Lọc theo danh mục --}}
                    <aside class="widget widget_shop">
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
            <div class="ps-layout__right">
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
            </div>
        </div>
    </div>
</div>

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
                applyFilter({
                    min: minInput.value,
                    max: maxInput.value
                });
            });
        }

        // --- Checkbox brand (nhiều giá trị) ---
        document.querySelectorAll('.brand-checkbox').forEach(cb => {
            cb.addEventListener('change', function() {
                const selected = Array.from(document.querySelectorAll(
                        '.brand-checkbox:checked'))
                    .map(b => b.value);
                applyFilter({
                    'brand[]': selected.length ? selected : null
                });
            });
        });

        // // --- Checkbox attributes (nhiều giá trị, tick đúng theo URL) ---
        // document.querySelectorAll('.attribute-checkbox').forEach(cb => {
        //     cb.addEventListener('change', function() {
        //         const attrId = this.dataset.attributeId;
        //         const selected = Array.from(document.querySelectorAll(
        //             `.attribute-checkbox[data-attribute-id="${attrId}"]:checked`
        //         )).map(b => b.value);

        //         applyFilter({
        //             [`attribute[${attrId}]`]: selected.length ? selected : null
        //         });
        //     });
        // });


        // --- Checkbox attributes (hỗ trợ nhiều giá trị / attribute) ---
document.querySelectorAll('.attribute-checkbox').forEach(cb => {
    cb.addEventListener('change', function() {
        const attrId = this.dataset.attributeId;
        const url = new URL(window.location.href);
        const key = `attribute[${attrId}][]`;

        // Lấy tất cả giá trị hiện có trong URL
        let current = url.searchParams.getAll(key);

        if (this.checked) {
            // Nếu tick mới thì thêm giá trị vào mảng (tránh trùng)
            if (!current.includes(this.value)) {
                current.push(this.value);
            }
        } else {
            // Nếu bỏ tick thì xóa giá trị khỏi mảng
            current = current.filter(v => v !== this.value);
        }

        // Xóa hết param cũ và thêm lại những giá trị còn giữ
        url.searchParams.delete(key);
        current.forEach(v => url.searchParams.append(key, v));

        // Cập nhật lại URL
        window.location.href = url.toString();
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
                    if (cb.value === value) {
                        cb.checked = true;
                    }
                });
            }
        });
    });

    // --- Hàm applyFilter chuẩn (dùng cho tất cả filter) ---
    function applyFilter(params) {
        const url = new URL(window.location.href);

        Object.keys(params).forEach(key => {
            const value = params[key];

            if (Array.isArray(value)) {
                // Xóa cũ và thêm mới duy nhất
                url.searchParams.delete(key);
                value.forEach(v => {
                    if (v !== null && v !== '') {
                        url.searchParams.append(key, v);
                    }
                });
            } else {
                // Nếu single (min, max hoặc null để xóa)
                if (value === null || value === '' || value === false) {
                    url.searchParams.delete(key);
                } else {
                    url.searchParams.set(key, value);
                }
            }
        });

        window.location.href = url.toString();
    }
</script>
