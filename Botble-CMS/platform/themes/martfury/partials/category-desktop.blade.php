@forelse($categories as $category)
    @php
        $children = $category->children;
        $hasChildren = $children->isNotEmpty();
    @endphp
    <li class="{{ $hasChildren ? 'menu-item-has-children' : '' }}">
        {{-- <a href="{{ $category->url ?? '#' }}">{{ $category->name }}</a> --}}
        <a href="{{ route('public.products', array_merge(request()->query(), ['category' => $category->slug])) }}">
            {{ $category->name }}
        </a>
        @if($hasChildren)
            <span class="sub-toggle"><i class="fa fa-angle-right"></i></span>
            <ul class="sub-menu">
                @foreach($children as $child)
                    @php
                        $grandChildren = $child->children()->published()->orderBy('name')->get();
                        $hasGrandChildren = $grandChildren->isNotEmpty();
                    @endphp
                    <li class="{{ $hasGrandChildren ? 'menu-item-has-children' : '' }}">
                        {{-- <a href="{{ $child->url ?? '#' }}">{{ $child->name }}</a> --}}
                        <a href="{{ route('public.products', array_merge(request()->query(), ['category' => $child->slug])) }}">
                            {{ $child->name }}
                        </a>
                        @if($hasGrandChildren)
                            <span class="sub-toggle"><i class="fa fa-angle-right"></i></span>
                            <ul class="sub-menu">
                                @foreach($grandChildren as $grandChild)
                                    {{-- <li><a href="{{ $grandChild->url ?? '#' }}">{{ $grandChild->name }}</a></li> --}}
                                    <a href="{{ route('public.products', array_merge(request()->query(), ['category' => $grandChild->slug])) }}">
                                            {{ $grandChild->name }}
                                        </a>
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

<style>
    @media (min-width: 1200px) {
        .menu--dropdown {
            position: relative;
        }

        /* Menu cấp 1: hiện submenu bên phải, căn theo dòng hiện tại */
        .menu--dropdown > li.menu-item-has-children {
            position: relative;
        }

        .menu--dropdown > li.menu-item-has-children > .sub-menu {
            position: absolute;
            left: 100%;
            top: 0; /* Căn theo dòng hiện tại */
            width: 220px;
            background: #fff;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-radius: 4px;
            opacity: 0;
            visibility: hidden;
            transform: translateX(-10px);
            transition: all 0.3s ease;
            z-index: 999;
            padding: 10px 0;
        }

        .menu--dropdown > li.menu-item-has-children:hover > .sub-menu {
            opacity: 1;
            visibility: visible;
            transform: translateX(0);
        }

        /* Menu cấp 2: hiện submenu tiếp bên phải */
        .menu--dropdown .sub-menu .menu-item-has-children {
            position: relative;
        }

        .menu--dropdown .sub-menu .menu-item-has-children > .sub-menu {
            position: absolute;
            left: 100%;
            top: 0;
            width: 200px;
            background: #fff;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-radius: 4px;
            opacity: 0;
            visibility: hidden;
            transform: translateX(-10px);
            transition: all 0.3s ease;
            z-index: 1000;
            padding: 10px 0;
        }

        .menu--dropdown .sub-menu .menu-item-has-children:hover > .sub-menu {
            opacity: 1;
            visibility: visible;
            transform: translateX(0);
        }

        /* Cải thiện giao diện */
        .menu--dropdown .sub-menu a {
            display: block;
            padding: 8px 20px;
            color: #333;
            font-size: 14px;
            white-space: nowrap;
        }

        .menu--dropdown .sub-menu a:hover {
            background: #f8f8f8;
            color: #e6a756;
        }

        .menu--dropdown .sub-toggle {
            display: none !important; /* Ẩn mũi tên trên desktop */
        }

        /* Thêm mũi tên nhận biết cho menu con */
        .menu--dropdown .menu-item-has-children > a::after {
            content: ">"; /* Dấu mũi tên sang phải */
            float: right;
            font-weight: bold;
            color: #999;
            margin-left: 8px;
            transition: transform 0.2s;
        }

        .menu--dropdown .menu-item-has-children:hover > a::after {
            transform: translateX(3px);
            color: #e6a756;
        }


    }
</style>
