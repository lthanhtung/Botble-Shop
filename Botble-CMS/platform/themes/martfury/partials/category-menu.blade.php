@php
    use Botble\CategoryProduct\Models\Categoryproduct;

    $categories = Categoryproduct::published()
        ->root()
        ->orderBy('created_at', 'desc')
        ->with(['children' => function ($query) {
            $query->published()->orderBy('name');
        }])
        ->get();
@endphp

    <!-- Desktop: menu--dropdown -->
<div class="d-none d-xl-block">
    <ul class="menu--dropdown">
        {!! Theme::partial('category-desktop',compact('categories')) !!}

    </ul>
</div>

<!-- Mobile: menu--mobile -->
<div class="d-xl-none">
    <ul class="menu--mobile">
        {!! Theme::partial('category-mobile',compact('categories')) !!}

    </ul>
</div>
