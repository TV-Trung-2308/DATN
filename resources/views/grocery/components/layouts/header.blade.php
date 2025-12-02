@include('grocery.components.layouts.sidebar-menu')
<header>
    <div class="header">
        <div class="header-layout-4 header-bottom">
            <div id="header-sticky" class="header-4">
                <div class="mega-menu-wrapper">
                    <div class="header-main-4">
                        <div class="header-left">
                            <div class="header-logo">
                                <a href="{{ route('home') }}">
                                    <img src="{{ $setting->logo }}" alt="logo not found">
                                </a>
                            </div>
                            <div class="mean__menu-wrapper grocery__menu d-none d-lg-block">
                                <div class="main-menu">
                                    <nav id="mobile-menu">
                                        <ul>
                                            @foreach($setting->header_links as $item)
                                                <li>
                                                    <a href="{{ $item['link'] }}">{{ $item['label'] }}</a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </div>
                        <div class="header-right d-inline-flex align-items-center justify-content-end">
                            <div class="header-search d-none d-xxl-block">
                                <form action="{{ route('category.index') }}">
                                    <input type="text" name="search" placeholder="Tên sản phẩm...">
                                    <button class="grocery-bg" type="submit">
                                        <i class="fas fa-search text-white"></i>
                                    </button>
                                </form>
                            </div>
                            <div class="header-action d-flex align-items-center ml-30">
                                <div class="header-action-item position-relative">
                                    <a href="{{ route('wishlist.index') }}" class="header-action-btn">
                                        <i class="far fa-heart fs-1"></i>
                                        @if ($wishlist->isNotEmpty())
                                            <span class="header-action-badge grocery-bg">{{ $wishlist->count() }}</span>
                                        @endif
                                    </a>
                                    @include('grocery.modifiers.simple-toast', ['message' => session('add-wishlist-success'), 'type' => 'add'])
                                    @include('grocery.modifiers.simple-toast', ['message' => session('remove-wishlist-success'), 'type' => 'remove'])
                                </div>
                                <div class="header-action-item position-relative">
                                    <a href="{{ route('cart.index') }}" class="header-action-btn cartmini-open-btn">
                                        <i class="far fa-cart-shopping fs-1"></i>
                                        @if ($cart->isNotEmpty())
                                            <span class="header-action-badge grocery-bg">{{ $cart->count() }}</span>
                                        @endif
                                    </a>
                                    @include('grocery.modifiers.simple-toast', ['message' => session('add-cart-success'), 'type' => 'add'])
                                    @include('grocery.modifiers.simple-toast', ['message' => session('order-success'), 'type' => 'order'])
                                    @include('grocery.modifiers.simple-toast', ['message' => session('remove-cart-success'), 'type' => 'remove'])
                                </div>
                            </div>
                            <div class="header-humbager ml-30">
                                <a class="sidebar__toggle" href="javascript:void(0)">
                                    <div class="bar-icon-2">
                                        <span></span>
                                        <span></span>
                                        <span></span>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
