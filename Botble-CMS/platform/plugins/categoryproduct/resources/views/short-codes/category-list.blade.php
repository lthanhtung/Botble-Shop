<div class="category-list-shortcode">
    <h3>{{ $title ?? 'Danh sách Category' }}</h3>

    @foreach(\Botble\CategoryProduct\Models\Categoryproduct::with('products')->get() as $category)
        <div class="mb-4 border p-3 rounded">
            <h4>{{ $category->name }}</h4>

            @if($category->products->isNotEmpty())
                <ul class="pl-4">
                    @foreach($category->products as $product)
                        <li>
                            <strong>{{ $product->name }}</strong><br>
                            <small>{{ $product->price }} VNĐ</small><br>
                            <small>SKU: {{ $product->sku }}</small>
                        </li>
                    @endforeach
                </ul>
            @else
                <p><em>Chưa có sản phẩm nào trong danh mục này.</em></p>
            @endif
        </div>
    @endforeach
</div>
