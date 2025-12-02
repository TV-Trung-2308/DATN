<x-layouts.grocery-layout>
    <main>
        <div class="breadcrumb__area theme-bg-1 p-relative z-index-11 pt-95 pb-95">
            <div
                class="breadcrumb__thumb"
                data-background="{{ asset('assets/imgs/banner/wishlist-banner.png') }}"
                style="background-repeat: no-repeat; background-size: cover"
            ></div>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xxl-12">
                        <div class="breadcrumb__wrapper text-center">
                            <h2 class="breadcrumb__title">Danh sách yêu thích</h2>
                            <div class="breadcrumb__menu">
                                <nav>
                                    <ul>
                                        <li><span><a href="{{ route('home') }}">Trang chủ</a></span></li>
                                        <li><span>Danh sách yêu thích</span></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="cart-area section-space">
            <div class="container">
                @if(count($products))
                    <div class="row">
                        <div class="col-12">
                            <div class="table-content table-responsive">
                                <table class="table">
                                    <thead>
                                    <tr>
                                        <th class="product-thumbnail">Hình ảnh</th>
                                        <th class="cart-product-name">Sản phẩm</th>
                                        <th class="product-category" style="width: 200px">Loại sản phẩm</th>
                                        <th class="product-price">Giá bán</th>
                                        <th class="product-remove"></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($products as $product)
                                            <tr x-data="{ product: {{ Js::from($product) }}, quantity: 1 }">
                                                <td class="product-thumbnail">
                                                    <a href="{{ route('product.show', $product->slug ?? '') }}">
                                                        <img src="{{ $product->image }}" alt="">
                                                    </a>
                                                </td>
                                                <td class="product-name">
                                                    <a href="{{ route('product.show', $product->slug ?? '') }}">
                                                        {{ $product->name }}
                                                    </a>
                                                </td>
                                                <td class="product-category">
                                                    <div class="d-flex align-items-center flex-wrap gap-2 fs-6 text-white">
                                                        @foreach($product->categories as $category)
                                                            <div class="grocery-bg px-2 rounded-5">{{ $category->name }}</div>
                                                        @endforeach
                                                    </div>
                                                </td>
                                                <td class="product-price">
                                                    <span class="amount">{{ number_format($product->sale_price).' VND' }}</span>
                                                </td>
                                                <td class="product-remove">
                                                    <form action="{{ route('wishlist.destroy') }}" method="POST">
                                                        @method('DELETE')
                                                        @csrf
                                                        <input type="hidden" name="product_id" value="{{ $product->id }}" />
                                                        <button type="submit"><i class="fa fa-times"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="row justify-content-center">
                        <div class="col-xxl-6 col-xl-6 col-md-6">
                            <div class="error-thumb w-img mb-50">
                                <img src="{{ asset('assets/imgs/work/empty.png') }}" alt="">
                            </div>
                            <div class="error-content text-center">
                                <h2 class="section-title">Hãy mua sắm yêu thích của bạn ngay thôi nào!</h2>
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
        </div>
    </main>
</x-layouts.grocery-layout>
