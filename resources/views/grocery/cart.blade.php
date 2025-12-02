<x-layouts.grocery-layout>
    <main>
        <div class="breadcrumb__area theme-bg-1 p-relative z-index-11 pt-95 pb-95">
            <div
                class="breadcrumb__thumb"
                data-background="{{ asset('assets/imgs/banner/banner-bg.png') }}"
                style="background-repeat: no-repeat; background-size: cover"
            ></div>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xxl-12">
                        <div class="breadcrumb__wrapper text-center">
                            <h2 class="breadcrumb__title">Giỏ hàng</h2>
                            <div class="breadcrumb__menu">
                                <nav>
                                    <ul>
                                        <li><span><a href="{{ route('home') }}">Trang chủ</a></span></li>
                                        <li><span>Giỏ hàng</span></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="cart-area section-space" x-data="{ total: 0 }" x-modelable="total">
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
                                        <th class="product-price">Giá bán</th>
                                        <th class="product-quantity">Số lượng</th>
                                        <th class="product-subtotal">Tổng tiền</th>
                                        <th class="product-remove"></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($products as $product)
                                            <tr
                                                x-data="{ product: {{ Js::from($product['product']) }}, quantity: {{ Js::from($product['quantity']) }} }"
                                                x-init="
                                                    $watch('quantity', (newValue, oldValue) => total = total + (product.sale_price * (newValue - oldValue)))
                                                    total = total + product.sale_price * quantity
                                                "
                                            >
                                                <td class="product-thumbnail">
                                                    <a href="{{ route('product.show', $product->slug ?? '') }}">
                                                        <img src="{{ $product['product']->image }}" alt="">
                                                    </a>
                                                </td>
                                                <td class="product-name">
                                                    <a href="{{ route('product.show', $product['product']->slug ?? '') }}">
                                                        {{ $product['product']->name }}
                                                    </a>
                                                </td>
                                                <td class="product-price">
                                                    <span class="amount">{{ number_format($product['product']->sale_price).' VND' }}</span>
                                                </td>
                                                <td class="product-quantity text-center">
                                                    <div class="product-quantity mt-10 mb-10">
                                                        <div class="product-quantity-form">
                                                            <button class="cart-minus" x-on:click="() => {
                                                                quantity -= (quantity > 1)
                                                                const csrfToken = document.head.querySelector('[name~=csrf-token][content]').content;
                                                                fetch('/cart', {
                                                                    method: 'PUT',
                                                                    body: JSON.stringify({quantity, product_id: product.id}),
                                                                     headers: {
                                                                        'Content-Type': 'application/json',
                                                                        'X-CSRF-Token': csrfToken
                                                                    }
                                                                })
                                                            }">
                                                                <i class="far fa-minus"></i>
                                                            </button>
                                                            <input class="cart-input" type="text" x-model="quantity">
                                                            <button class="cart-plus" x-on:click="() => {
                                                                quantity += 1;
                                                                const csrfToken = document.head.querySelector('[name~=csrf-token][content]').content;
                                                                fetch('/cart', {
                                                                    method: 'PUT',
                                                                    body: JSON.stringify({quantity, product_id: product.id}),
                                                                     headers: {
                                                                        'Content-Type': 'application/json',
                                                                        'X-CSRF-Token': csrfToken
                                                                    }
                                                                })
                                                            }">
                                                                <i class="far fa-plus"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="product-subtotal">
                                                    <span class="amount" x-text="`${Number(parseInt(product.sale_price * quantity).toFixed()).toLocaleString()} VND`" />
                                                </td>
                                                <td class="product-remove">
                                                    <form action="{{ route('cart.destroy') }}" method="POST">
                                                        @method('DELETE')
                                                        @csrf
                                                        <input type="hidden" name="product_id" value="{{ $product['product']->id }}" />
                                                        <button type="submit"><i class="fa fa-times"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="row">
                                <div class="col-lg-6 ml-auto">
                                    <div class="cart-page-total">
                                        <h2>Thanh toán</h2>
                                        <ul class="mb-20">
                                            <li>Tổng cộng
                                                <span x-text="`${Number(parseInt(total).toFixed()).toLocaleString()} VND`"></span>
                                            </li>
                                        </ul>
                                        <a class="fill-btn" href="{{ route('order.index') }}">
                                      <span class="fill-btn-inner">
                                         <span class="fill-btn-normal">Đặt hàng</span>
                                         <span class="fill-btn-hover">Đặt hàng</span>
                                      </span>
                                        </a>
                                    </div>
                                </div>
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
                                <h2 class="section-title">Giỏ hàng rỗng</h2>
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
