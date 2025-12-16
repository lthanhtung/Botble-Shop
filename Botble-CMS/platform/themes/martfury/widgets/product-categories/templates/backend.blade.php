{{-- <div class="mb-3">
    <label class="form-label" for="widget-name">{{ trans('core/base::forms.name') }}</label>
    <input
        class="form-control"
        name="name"
        type="text"
        value="{{ $config['name'] }}"
    >
</div>

<div class="mb-3 product-categories-select">
    <div class="multi-choices-widget list-item-checkbox">
        <ul>
            @foreach (ProductCategoryHelper::getActiveTreeCategories() as $category)
                <li>
                    <label>
                        <input
                            name="categories[]"
                            type="checkbox"
                            value="{{ $category->id }}"
                            @if (in_array($category->id, $config['categories'])) checked="checked" @endif
                        >
                        {{ $category->name }}
                    </label>
                    @if ($category->activeChildren->isNotEmpty())
                        <ul style="padding-left: 20px">
                            @foreach ($category->activeChildren as $child)
                                <li>
                                    <label>
                                        <input
                                            name="categories[]"
                                            type="checkbox"
                                            value="{{ $child->id }}"
                                            @if (in_array($child->id, $config['categories'])) checked="checked" @endif
                                        >
                                        {{ $child->name }}
                                    </label>
                                    @if ($child->activeChildren->isNotEmpty())
                                        <ul style="padding-left: 20px">
                                            @foreach ($child->activeChildren as $item)
                                                <li>
                                                    <label>
                                                        <input
                                                            name="categories[]"
                                                            type="checkbox"
                                                            value="{{ $item->id }}"
                                                            @if (in_array($item->id, $config['categories'])) checked="checked" @endif
                                                        >
                                                        {{ $item->name }}
                                                    </label>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
</div>

<style>
    .product-categories-select .list-item-checkbox {
        background: #f1f1f1;
        margin-bottom: 20px;
        padding-left: 15px !important;
    }

    .product-categories-select .list-item-checkbox input[type=checkbox] {
        margin-left: 2px;
    }
</style> --}}

{{-- Trên là code mẫu --}}

@php
    use Botble\CategoryProduct\Models\Categoryproduct;

    // Dùng closure thay vì function toàn cục để tránh lỗi trùng
    $renderCategoryCheckboxes = function ($categories, $config, $level = 0) use (&$renderCategoryCheckboxes) {
        foreach ($categories as $category) {
            echo '<li>';
            echo '<label>';
            echo '<input name="categories[]" type="checkbox" value="' . $category->id . '"';
            if (in_array($category->id, $config['categories'])) echo ' checked="checked"';
            echo '> ' . str_repeat('&nbsp;&nbsp;', $level) . e($category->name);
            echo '</label>';

            if ($category->children->isNotEmpty()) {
                echo '<ul style="padding-left: 20px">';
                $renderCategoryCheckboxes($category->children, $config, $level + 1);
                echo '</ul>';
            }

            echo '</li>';
        }
    };

    // Tạo cây danh mục (tối đa 3 cấp)
    $rootCategories = Categoryproduct::whereNull('parent_id')->where('status', 'published')->get();
    foreach ($rootCategories as $category) {
        $category->children = Categoryproduct::where('parent_id', $category->id)->where('status', 'published')->get();
        foreach ($category->children as $child) {
            $child->children = Categoryproduct::where('parent_id', $child->id)->where('status', 'published')->get();
        }
    }
@endphp

<div class="mb-3">
    <label class="form-label" for="widget-name">{{ trans('core/base::forms.name') }}</label>
    <input
        class="form-control"
        name="name"
        type="text"
        value="{{ $config['name'] }}"
    >
</div>

<div class="mb-3 category-products-select">
    <div class="multi-choices-widget list-item-checkbox">
        <ul>
            @php $renderCategoryCheckboxes($rootCategories, $config); @endphp
        </ul>
    </div>
</div>

<style>
    .category-products-select .list-item-checkbox {
        background: #f1f1f1;
        margin-bottom: 20px;
        padding-left: 15px !important;
    }

    .category-products-select .list-item-checkbox input[type=checkbox] {
        margin-left: 2px;
    }
</style>
