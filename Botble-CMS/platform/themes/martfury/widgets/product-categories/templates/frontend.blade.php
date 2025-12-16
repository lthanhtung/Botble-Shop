{{-- @if (is_plugin_active('ecommerce'))
    <div>
        <p>
            @if ($config['name'])
                <strong>{{ $config['name'] }}:</strong>
            @endif

            @foreach ($categories as $category)
                <a
                    href="{{ $category->url }}"
                    title="{{ $category->name }}"
                >{{ $category->name }}</a>
            @endforeach
        </p>
    </div>
@endif --}}

{{-- Trên là code mẫu --}}

@if (is_plugin_active('categoryproduct'))
    <div>
        <p>
            @if ($config['name'])
                <strong>{{ $config['name'] }}:</strong>
            @endif

            @foreach ($categories as $category)
                <a
                    href="{{ url('products?category=' . $category->slug) }}"
                    title="{{ $category->name }}"
                >
                    {{ $category->name }}
                </a>
            @endforeach
        </p>
    </div>
@endif
