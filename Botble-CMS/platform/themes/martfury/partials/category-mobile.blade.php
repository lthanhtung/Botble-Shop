@forelse($categories as $category)
    @php
        $children = $category->children;
        $hasChildren = $children->isNotEmpty();
    @endphp
    <li class="{{ $hasChildren ? 'menu-item-has-children' : '' }}">
        <a href="{{ $category->url ?? '#' }}">{{ $category->name }}</a>
        @if ($hasChildren)
            <span class="sub-toggle"></span>
            <ul class="sub-menu">

                @foreach ($children as $child)
                    @php
                        $grandChildren = $child->children()->published()->orderBy('name')->get();
                        $hasGrandChildren = $grandChildren->isNotEmpty();
                    @endphp
                    <li class="{{ $hasGrandChildren ? 'menu-item-has-children' : '' }}">
                        <a
                            href="{{ route('public.products', array_merge(request()->query(), ['category' => $child->slug])) }}">
                            {{ $child->name }}
                        </a>
                        @if ($hasGrandChildren)
                            <span class="sub-toggle"></span>
                            <ul class="sub-menu">
                                @foreach ($grandChildren as $grandChild)
                                    <li>
                                        <a
                                            href="{{ route('public.products', array_merge(request()->query(), ['category' => $grandChild->slug])) }}">
                                            {{ $grandChild->name }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach



            </ul>
        @endif
    </li>
@empty
    <li><a href="#">{{ __('No categories') }}</a></li>
@endforelse
