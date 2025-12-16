    {!! Theme::partial('header-meta') !!}

    <body @if (Theme::get('pageId')) id="{{ Theme::get('pageId') }}" @endif
        @if (BaseHelper::isRtlEnabled()) dir="rtl" @endif>
        {!! apply_filters(THEME_FRONT_BODY, null) !!}
        <div id="alert-container"></div>

        @if (theme_option('preloader_enabled', 'no') == 'yes')
            <div id="loader-wrapper">
                <div class="preloader-loading"></div>
                <div class="loader-section section-left"></div>
                <div class="loader-section section-right"></div>
            </div>
        @endif

        {!! Theme::get('topHeader') !!}

        <header class="header header--1"
            data-sticky="{{ Theme::get('stickyHeader', theme_option('sticky_header_enabled', 'yes') == 'yes' ? 'true' : 'false') }}">
            <div class="header__top">
                <div class="ps-container align-items-center">
                    <div class="header__left">
                        <div class="menu--product-categories">
                            <div class="menu__toggle"><i class="icon-menu"></i><span>
                                    {{ __('Shop by Department') }}</span></div>
                            <div class="menu__content" style="display: none">
                                <ul class="menu--dropdown">
                                    {{--                            @php --}}
                                    {{--                                $categoriesDropdown = ' --}}
                                    {{--                                    <li><a href="#">Electronics</a></li> --}}
                                    {{--                                    <li><a href="#">Fashion</a></li> --}}
                                    {{--                                    <li><a href="#">Home & Garden</a></li> --}}
                                    {{--                                    <li><a href="#">Sports</a></li> --}}
                                    {{--                                    <li><a href="#">Books</a></li> --}}
                                    {{--                                '; --}}
                                    {{--                            @endphp --}}
                                    {{--                            {!! $categoriesDropdown !!} --}}

                                    {{--                            THêm category động --}}
                                    {!! Theme::partial('category-menu') !!}


                                </ul>
                            </div>
                        </div>
                        <a class="ps-logo" href="{{ BaseHelper::getHomepageUrl() }}">
                            {!! Theme::getLogoImage(['style' => 'max-height: 40px']) !!}
                        </a>
                    </div>

                    <div class="header__center">
                        <form class="ps-form--quick-search" action=""
                            data-ajax-url="{{ route('public.ajax.search-products') }}" method="get">
                            <div class="form-group--icon">
                                {{--                        <div class="product-cat-label">{{ __('All') }}</div> --}}
                                {{--                        <select class="form-control product-category-select" name="categories[]"> --}}
                                {{--                            <option value="0">{{ __('All') }}</option> --}}
                                {{--                            <option value="1">Electronics</option> --}}
                                {{--                            <option value="2">Fashion</option> --}}
                                {{--                            <option value="3">Home & Garden</option> --}}
                                {{--                        </select> --}}

                                <div class="form-group--icon">
                                    <div class="product-cat-label">{{ __('All') }}</div>
                                    {!! Theme::partial('category-search-select') !!}
                                </div>


                            </div>
                            <input class="form-control input-search-product" name="q" type="text"
                                placeholder="{{ __("I'm shopping for...") }}" autocomplete="off">
                            <div class="spinner-icon">
                                <i class="fa fa-spin fa-spinner"></i>
                            </div>
                            <button type="submit">{{ __('Search') }}</button>
                            <div class="ps-panel--search-result"></div>
                        </form>
                    </div>

                    <div class="header__right">
                        <div class="header__actions">
                            {!! apply_filters('before_theme_header_actions', null) !!}

                            <a class="header__extra btn-compare" href="#"><i
                                    class="icon-chart-bars"></i><span><i>2</i></span></a>
                            <a class="header__extra btn-wishlist" href="#"><i
                                    class="icon-heart"></i><span><i>3</i></span></a>

                            {{-- <div class="ps-cart--mini">
                                <a class="header__extra btn-shopping-cart" href="#"><i
                                        class="icon-bag2"></i><span><i>1</i></span></a>
                                <div class="ps-cart--mobile"></div>
                            </div> --}}

                            {{-- <div class="ps-cart--mini"> --}}
                            {{--                                <a class="header__extra btn-shopping-cart" href="#"> --}}
                            {{--                                    <i class="icon-bag2"></i> --}}
                            {{--                                    --}}{{-- <span><i>{{ Cart::instance('cart')->count() }}</i></span> --}}
                            {{--                                    <span><i>{{ Cart::instance('cart')->count() ?: 0 }}</i></span> --}}

                            {{--                                </a> --}}
                            {{-- <a class="header__extra btn-shopping-cart" href="#"><i
                                        class="icon-bag2"></i><span><i>1</i></span></a>
                                <div class="ps-cart--mobile">
                                    {!! Theme::partial('cart') !!}
                                </div>
                            </div> --}}

                            <div class="ps-cart--mini">
                                <a class="header__extra btn-shopping-cart" href="#">
                                    <i class="icon-bag2"></i>
                                    <span><i>{{ \Botble\ProductManager\Cart\Cart::count() }}</i></span>
                                </a>
                                <div class="ps-cart--mobile">
                                    {!! Theme::partial('cart') !!}
                                </div>
                            </div>


                            {!! apply_filters('after_theme_header_actions', null) !!}

                            <div class="ps-block--user-header">
                                <div class="ps-block__left"><i class="icon-user"></i></div>
                                <div class="ps-block__right">
                                    <a href="#" class="customer-name">John Doe</a>
                                    <a href="#">{{ __('Logout') }}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <nav class="navigation">
                <div class="ps-container">
                    <div class="navigation__left">
                        <div class="menu--product-categories">
                            <div class="menu__toggle"><i class="icon-menu"></i><span>
                                    {{ __('Shop by Department') }}</span></div>
                            <div class="menu__content" style="display: none">
                                <ul class="menu--dropdown">
                                    {{--                            {!! $categoriesDropdown !!} --}}
                                    {!! Theme::partial('category-menu') !!}
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="navigation__right">
                        {!! Menu::renderMenuLocation('main-menu', [
                            'view' => 'menu',
                            'options' => ['class' => 'menu'],
                        ]) !!}

                        <ul class="navigation__extra">
                            <li><a href="#">{{ __('Sell On Martfury') }}</a></li>
                            <li><a href="#">{{ __('Track your order') }}</a></li>
                            <li>
                                <div class="ps-dropdown">
                                    <a href="#"><span>USD</span></a>
                                    <ul class="ps-dropdown-menu">
                                        <li><a href="#"><span>VND</span></a></li>
                                        <li><a href="#"><span>EUR</span></a></li>
                                        <li><a href="#"><span>GBP</span></a></li>
                                    </ul>
                                </div>
                            </li>
                            <li>
                                <div class="ps-dropdown">
                                    <a href="#"><span>English</span></a>
                                    <ul class="ps-dropdown-menu">
                                        <li><a href="#"><span>Tiếng việt</span></a></li>
                                        <li><a href="#"><span>Français</span></a></li>
                                        <li><a href="#"><span>Español</span></a></li>
                                    </ul>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
        </header>

        @if (Theme::get('headerMobile'))
            {!! Theme::get('headerMobile') !!}
        @else
            {!! Theme::partial('header-mobile') !!}
        @endif

        <div class="ps-panel--sidebar" id="cart-mobile" style="display: none">
            <div class="ps-panel__header">
                <h3>{{ __('Shopping Cart') }}</h3>
            </div>
            <div class="navigation__content">
                <div class="ps-cart--mobile"></div>
            </div>
        </div>

        <div class="ps-panel--sidebar" id="navigation-mobile" style="display: none">
            <div class="ps-panel__header">
                <h3>{{ __('Categories') }}</h3>
            </div>
            <div class="ps-panel__content">
                <ul class="menu--mobile">
                    {{--            {!! $categoriesDropdown !!} --}}
                    {!! Theme::partial('category-menu') !!}
                </ul>
            </div>
        </div>

        <div class="navigation--list">
            <div class="navigation__content">
                <a class="navigation__item ps-toggle--sidebar" href="#menu-mobile"><i class="icon-menu"></i><span>
                        {{ __('Menu') }}</span></a>
                <a class="navigation__item ps-toggle--sidebar" href="#navigation-mobile"><i
                        class="icon-list4"></i><span> {{ __('Categories') }}</span></a>
                <a class="navigation__item ps-toggle--sidebar" href="#search-sidebar"><i
                        class="icon-magnifier"></i><span> {{ __('Search') }}</span></a>
                <a class="navigation__item ps-toggle--sidebar" href="#cart-mobile"><i class="icon-bag2"></i><span>
                        {{ __('Cart') }}</span></a>
            </div>
        </div>

        <div class="ps-panel--sidebar" id="search-sidebar" style="display: none">
            <div class="ps-panel__header">
                <form class="ps-form--search-mobile" action=""
                    data-ajax-url="{{ route('public.ajax.search-products') }}" method="get">
                    <div class="form-group--nest position-relative">
                        <input class="form-control input-search-product" name="q"
                            value="{{ BaseHelper::stringify(request()->query('q')) }}" type="text"
                            autocomplete="off" placeholder="{{ __('Search something...') }}">
                        <div class="spinner-icon">
                            <i class="fa fa-spin fa-spinner"></i>
                        </div>
                        <button type="submit"><i class="icon-magnifier"></i></button>
                        <div class="ps-panel--search-result"></div>
                    </div>
                </form>
            </div>
            <div class="navigation__content"></div>
        </div>

        <div class="ps-panel--sidebar" id="menu-mobile" style="display: none">
            <div class="ps-panel__header">
                <h3>{{ __('Menu') }}</h3>
            </div>
            <div class="ps-panel__content">
                {!! Menu::renderMenuLocation('main-menu', [
                    'view' => 'menu',
                    'options' => ['class' => 'menu--mobile'],
                ]) !!}

                <ul class="menu--mobile menu--mobile-extra">
                    <li><a href="#"><i class="icon-check-square"></i>
                            <span>{{ __('Track your order') }}</span></a></li>
                    <li><a href="#"><i class="icon-chart-bars"></i> <span>{{ __('Compare') }}</span></a></li>
                    <li><a href="#"><i class="icon-heart"></i> <span>{{ __('Wishlist') }}</span></a></li>

                    <li class="menu-item-has-children">
                        <a href="#"><span>USD</span></a>
                        <span class="sub-toggle"></span>
                        <ul class="sub-menu">
                            <li><a href="#"><span>EUR</span></a></li>
                            <li><a href="#"><span>GBP</span></a></li>
                        </ul>
                    </li>

                    <li class="menu-item-has-children">
                        <a href="#"><span>English</span></a>
                        <span class="sub-toggle"></span>
                        <ul class="sub-menu">
                            <li><a href="#"><span>Français</span></a></li>
                            <li><a href="#"><span>Español</span></a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
