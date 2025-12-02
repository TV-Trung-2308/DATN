<x-layouts.grocery-layout>
    <main>
        <div class="breadcrumb__area theme-bg-1 p-relative z-index-11 pt-95 pb-95">
            <div
                class="breadcrumb__thumb"
                data-background="{{ asset('assets/imgs/banner/category-banner.png') }}"
                style="background-repeat: no-repeat; background-size: cover"
            ></div>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xxl-12">
                        <div class="breadcrumb__wrapper text-center">
                            <h2 class="breadcrumb__title">Danh sách sản phẩm</h2>
                            <div class="breadcrumb__menu">
                                <nav>
                                    <ul>
                                        <li><span><a href="{{ route('home') }}">Trang chủ</a></span></li>
                                        <li><span>Danh sách sản phẩm</span></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <section class="bd-product__area section-space">
            <div class="container">
                <div class="row">
                    <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-6">
                        <div class="bd-product__result mb-30">
                            <h4>{{ isset($currentCategory) ? $currentCategory->name : 'Danh sách sản phẩm' }}</h4>
                        </div>
                    </div>
                    <div class="col-xxl-8 col-xl-8 col-lg-8 col-md-6">
                        <div
                            class="product__filter-wrapper d-flex flex-wrap align-items-center justify-content-md-end mb-30">
                            <div class="bd-product__filter-btn">
                                <strong><i class="fa-solid fa-list"></i> CHUYÊN MỤC</strong>
                            </div>
                            <div class="product__filter-count d-flex align-items-center">
                                <div class="btn-dropdown__options">
                                    <form>
                                        <select name="category" x-data @change="(e) => e.target.form[1].click()">
                                            <option value="">Danh sách sản phẩm</option>
                                            @foreach($categories as $category)
                                                <option
                                                    value="{{ $category->id }}"
                                                    @selected(isset($currentCategory) && $currentCategory->id === $category->id)
                                                >
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <button class="btn grocery-bg text-white text-uppercase d-none" type="submit"></button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xxl-12">
                        <div class="product__filter-tab">
                            <div class="tab-content" id="nav-tabContent">
                                <div class="row g-5">
                                    @if(count($products))
                                        @foreach($products as $product)
                                            <div class="col-xxl-3 col-xl-3 col-lg-4 col-md-6 col-sm-6">
                                                <div class="product-item">
                                                    <div class="product-badge">
                                                        @if ($product->sale_off)
                                                            <span
                                                                class="product-trending">Giảm giá {{$product->sale_off}}%</span>
                                                        @endif
                                                    </div>
                                                    <div class="product-thumb">
                                                        <a href="{{ route('product.show', $product->slug ?? '') }}">
                                                            <img src="{{ $product->image }}" alt="">
                                                        </a>
                                                    </div>
                                                    <div class="product-action-item">
                                                        <form action="{{ route('cart.store') }}" method="POST">
                                                            @csrf
                                                            <input type="hidden" name="product_id"
                                                                   value="{{ $product->id }}"/>
                                                            <button type="submit" class="product-action-btn">
                                                                <i class="fal fa-cart-shopping text-white"></i>
                                                                <span class="product-tooltip">Thêm vào giỏ hàng</span>
                                                            </button>
                                                        </form>
                                                        <button
                                                            x-data
                                                            type="button"
                                                            class="product-action-btn"
                                                            data-bs-toggle="modal"
                                                            @click="$store.product?.hold({{ Js::from($product) }})"
                                                            data-bs-target="#producQuickViewModal"
                                                        >
                                                            <i class="fal fa-eye text-white"></i>
                                                            <span class="product-tooltip">Xem nhanh</span>
                                                        </button>
                                                        @if ($wishlist->contains($product->id))
                                                            <form action="{{ route('wishlist.destroy') }}" method="POST">
                                                                @method('DELETE')
                                                                @csrf
                                                                <input type="hidden" name="product_id"
                                                                       value="{{ $product->id }}"/>
                                                                <button type="submit" class="product-action-btn bg-danger">
                                                                    <i class="fas fa-heart-crack text-white"></i>
                                                                    <span class="product-tooltip">Xóa khỏi danh sách yêu thích</span>
                                                                </button>
                                                            </form>
                                                        @else
                                                            <form action="{{ route('wishlist.store') }}" method="POST">
                                                                @csrf
                                                                <input type="hidden" name="product_id"
                                                                       value="{{ $product->id }}"/>
                                                                <button type="submit" class="product-action-btn">
                                                                    <i class="fal fa-heart text-white"></i>
                                                                    <span class="product-tooltip">Thêm vào danh sách yêu thích</span>
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                    <div class="product-content">
                                                        <div class="product-tag text-uppercase overflow-hidden"
                                                             style="height: 55px">
                                                            <div
                                                                class="grocery-clr">{{ $product->categories->pluck('name')->join(', ') }}</div>
                                                        </div>
                                                        <h4 class="product-title" style="height: 75px;">
                                                            <a href="{{ route('product.show', $product->slug ?? '') }}">{{ $product->name }}</a>
                                                        </h4>
                                                        <div class="product-price">
                                                            @if ($product->price)
                                                                <span class="product-old-price"><del>{{ number_format($product->price).' VND' }}</del></span>
                                                            @endif
                                                            <span
                                                                class="product-new-price">{{ number_format($product->sale_price).' VND' }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="row justify-content-center">
                                            <div class="col-xxl-6 col-xl-6 col-md-6">
                                                <div class="error-thumb w-img mb-50">
                                                    <img src="{{ asset('assets/imgs/work/empty.png') }}" alt="">
                                                </div>
                                                <div class="error-content text-center">
                                                    <h2 class="section-title">Không tìm thấy sản phẩm</h2>
                                                    <a href="{{ route('home') }}" class="fill-btn">
                                                        <span class="fill-btn-inner">
                                                           <span class="fill-btn-normal">Mua sắm ngay <i class="fa-regular fa-angle-right"></i></span>
                                                           <span class="fill-btn-hover">Mua sắm ngay <i class="fa-regular fa-angle-right"></i></span>
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                                @if($products->hasPages() && count($products))
                                    <div class="row">
                                        <div
                                            class="bd-basic__pagination mt-50 d-flex align-items-center justify-content-center">
                                            <nav>
                                                <ul>
                                                    @if (! $products->onFirstPage())
                                                        <li>
                                                            <a href="{{$products->previousPageUrl()}}"><i class="fa-regular fa-angle-left"></i></a>
                                                        </li>
                                                    @endif
                                                    @php
                                                        $start = $products->currentPage() < 3 ? 1 : $products->currentPage() - 2;
                                                        $end = $products->currentPage() + 3 > $products->total() ? $products->total() : $products->currentPage() + 2
                                                    @endphp
                                                    @foreach($products->getUrlRange($start, $end) as $page => $url)
                                                        <li>
                                                            @if ($page === $products->currentPage())
                                                                <span class="current">{{ $page }}</span>
                                                            @else
                                                                <a href="{{ $url }}">{{ $page }}</a>
                                                            @endif
                                                        </li>
                                                    @endforeach
                                                    @if (! $products->onLastPage())
                                                        <li>
                                                            <a href="{{$products->nextPageUrl()}}"><i class="fa-regular fa-angle-right"></i></a>
                                                        </li>
                                                    @endif
                                                </ul>
                                            </nav>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Product area end -->
    </main>
</x-layouts.grocery-layout>
