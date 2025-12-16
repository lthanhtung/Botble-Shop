{{-- <select class="ps-select ps-select-shop-sort" data-placeholder="{{ __('Sort Items') }}">
    @foreach (EcommerceHelper::getSortParams() as $key => $name)
        <option value="{{ $key }}" @if (request()->input('sort-by') == $key) selected @endif>{{ $name }}</option>
    @endforeach
</select> --}}
{{--
<select class="ps-select ps-select-shop-sort" name="sort-by" onchange="this.form.submit()">
    @php
        $sortOptions = [
            'default' => 'Mặc định',
            'name_asc' => 'Tên: A → Z',
            'name_desc' => 'Tên: Z → A',
            'price_asc' => 'Giá tăng dần',
            'price_desc' => 'Giá giảm dần',
            'latest' => 'Mới nhất',
        ];
        $currentSort = request()->input('sort-by', 'default');
    @endphp

    @foreach ($sortOptions as $key => $label)
        <option value="{{ $key }}" @if ($currentSort == $key) selected @endif>
            {{ $label }}
        </option>
    @endforeach
</select> --}}

@php
    $sortOptions = [
        'newest' => __('Mới nhất'),
        'oldest' => __('Cũ nhất'),
        'price_asc' => __('Giá tăng dần'),
        'price_desc' => __('Giá giảm dần'),
        'name_asc' => __('Tên A → Z'),
        'name_desc' => __('Tên Z → A'),
    ];
@endphp

<select class="ps-select ps-select-shop-sort" onchange="location = this.value;">
    @foreach ($sortOptions as $key => $label)
        <option value="{{ request()->fullUrlWithQuery(['sort-by' => $key]) }}"
            @if (request('sort-by') == $key) selected @endif>
            {{ $label }}
        </option>
    @endforeach
</select>
