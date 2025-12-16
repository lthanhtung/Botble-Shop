@php
    use Botble\CategoryProduct\Models\Categoryproduct;

    $categories = Categoryproduct::where('status', 'published')
        ->whereNull('parent_id')
        ->with(['children' => function ($q) {
            $q->where('status', 'published')->with(['children' => function ($sub) {
                $sub->where('status', 'published');
            }]);
        }])
        ->orderBy('name')
        ->get();

    // Đệ quy render với thụt lề theo cấp
    function renderCategoryOptions($categories, $level = 0)
    {
        foreach ($categories as $category) {
            $indent = str_repeat('&nbsp;&nbsp;&nbsp;&nbsp;', $level); // mỗi cấp thụt 4 khoảng trắng
            echo '<option value="' . $category->id . '">' . $indent . e($category->name) . '</option>';

            if ($category->children && $category->children->count()) {
                renderCategoryOptions($category->children, $level + 1);
            }
        }
    }
@endphp

<select class="form-control product-category-select" name="categories[]">
    <option value="0">{{ __('All') }}</option>
    @php renderCategoryOptions($categories); @endphp
</select>
