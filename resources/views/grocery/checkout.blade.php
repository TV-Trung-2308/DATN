<x-layouts.grocery-layout>
    <main>
        <div class="breadcrumb__area theme-bg-1 p-relative z-index-11 pt-95 pb-95">
            <div
                class="breadcrumb__thumb"
                data-background="{{ asset('assets/imgs/banner/order-banner.png') }}"
                style="background-repeat: no-repeat; background-size: cover"
            ></div>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xxl-12">
                        <div class="breadcrumb__wrapper text-center">
                            <h2 class="breadcrumb__title">Thanh toán</h2>
                            <div class="breadcrumb__menu">
                                <nav>
                                    <ul>
                                        <li><span><a href="{{ route('home') }}">Trang chủ</a></span></li>
                                        <li><span>Thanh toán</span></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <section class="checkout-area section-space">
            <div class="container">
                @if(count($products))
                <form action="{{ route('order.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        @if(session('order-failed'))
                            <div class="col-lg-12">
                                <div class="alert alert-danger">
                                    {{ session('order-failed') }}
                                </div>
                            </div>
                        @endif
                        <div class="col-lg-6">
                            <div class="checkbox-form">
                                <h3 class="mb-15">Thông tin vận chuyển</h3>
                                <div class="row g-5">
                                    @php
                                    $form = [
                                        'full_name' => [
                                            'label' => 'Họ và tên',
                                            'placeholder' => '',
                                            'span' => 12,
                                            'required' => true
                                        ],
                                        'phone' => [
                                            'label' => 'Số điện thoại',
                                            'placeholder' => '',
                                            'span' => 6,
                                            'required' => true
                                        ],
                                        'email' => [
                                            'label' => 'Email',
                                            'placeholder' => 'Địa chỉ email nhận thông tin đơn hàng',
                                            'span' => 6,
                                            'required' => true
                                        ],
                                        'province' => [
                                            'label' => 'Tỉnh / thành phố',
                                            'placeholder' => '',
                                            'span' => 12,
                                            'required' => true
                                        ],
                                        'district' => [
                                            'label' => 'Quận / huyện',
                                            'placeholder' => '',
                                            'span' => 6,
                                            'required' => true
                                        ],
                                        'ward' => [
                                            'label' => 'Xã / phường',
                                            'placeholder' => '',
                                            'span' => 6,
                                            'required' => true
                                        ],
                                        'address' => [
                                            'label' => 'Địa chỉ chi tiết',
                                            'placeholder' => 'Số nhà, ngõ ngách, phố, đường nhận hàng',
                                            'span' => 12,
                                            'required' => true
                                        ],
                                    ]
                                    @endphp
                                    @foreach($form as $key => $input)
                                        <div class="col-md-{{$input['span']}}">
                                            <div class="checkout-form-list">
                                                <label for="{{ $key }}">
                                                    {{ $input['label'] }}
                                                    @if ($input['required'])
                                                        <span class="required text-danger">*</span>
                                                    @endif
                                                </label>
                                                <input type="text" placeholder="{{ $input['placeholder'] }}" name="{{ $key }}" id="{{ $key }}" value="{{ old($key) }}">
                                            </div>
                                            @error($key)
                                                <div class="mt-2 text-danger">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                    </div>
                                    @endforeach
                                </div>
                                <div class="different-address">
                                    <div class="ship-different-title mt-5">
                                    </div>
                                    <div class="order-notes">
                                        <div class="checkout-form-list">
                                            <label for="note">Ghi chú</label>
                                            <textarea id="note" name="note" cols="30" rows="3" placeholder="Ghi chú thêm về đơn hàng"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="your-order">
                                <h3>Đơn hàng của bạn</h3>
                                <div class="your-order-table table-responsive">
                                    <table>
                                        <thead>
                                        <tr>
                                            <th class="product-name fw-bold">Tên sản phẩm</th>
                                            <th class="product-total fw-bold">Tổng số tiền</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                            @php($sum = 0)
                                            @php($index = 0)
                                            @foreach($products as $product)
                                                <tr class="cart_item">
                                                    <td class="product-name">
                                                        {{ $product['product']->name }}
                                                        <input type="hidden" name="product_ids[{{ $index }}][id]" value="{{ $product['product']->id }}" />
                                                        <input type="hidden" name="product_ids[{{ $index }}][quantity]" value="{{ $product['quantity'] }}" />
                                                        <strong class="product-quantity"> × {{ $product['quantity'] }}</strong>
                                                    </td>
                                                    <td class="product-total">
                                                        @php($total = $product['product']->sale_price * $product['quantity'])
                                                        @php($sum += $total)
                                                        <span class="amount">{{ number_format($total) }} VND</span>
                                                    </td>
                                                </tr>
                                                @php($index++)
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                        <tr class="cart-subtotal">
                                            <th class="fw-bold">Đơn hàng tạm tính</th>
                                            <td><span class="amount">{{ number_format($sum) }} VND</span></td>
                                        </tr>
                                        <tr class="shipping">
                                            <th class="fw-bold">Phí vận chuyển</th>
                                            <td>
                                                <span class="amount">{{ $sum > $setting->freeship_price ? 'Miễn phí giao hàng' : (number_format($setting->cod) . ' VND') }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">
                                                <div class="small fst-italic">Mĩễn phí giao hàng áp dụng cho đơn hàng từ {{ number_format($setting->freeship_price) }} VND</div>
                                            </td>
                                        </tr>
                                        <tr class="order-total">
                                            <th>Tổng thanh toán</th>
                                            <td><strong><span class="amount">{{ number_format(($sum > ($setting->freeship_price) ? 0 : $setting->cod) + $sum) }} VND</span></strong></td>
                                        </tr>
                                        </tfoot>
                                    </table>
                                </div>

                                <div class="payment-method">
                                    <div class="accordion">
                                        @php($bankTransfer = \App\Enums\PaymentMethodEnum::BANK_TRANSFER->value)
                                        @php($cod = \App\Enums\PaymentMethodEnum::COD->value)
                                        <div class="accordion-item">
                                            <h2 class="accordion-header d-flex gap-4 align-items-center">
                                                <input
                                                    type="radio"
                                                    name="payment_method"
                                                    value="{{ $bankTransfer }}"
                                                    @checked(old('payment_method') !== null ? intval(old('payment_method')) === $bankTransfer : $setting->default_payment_type === $bankTransfer)
                                                />
                                                 <button
                                                     class="accordion-button"
                                                     type="button"
                                                     data-bs-toggle="collapse"
                                                     data-bs-target="#BANK_TRANSFER"
                                                     aria-expanded="true"
                                                 >
                                                    Chuyển khoản trực tiếp
                                                </button>
                                            </h2>
                                            <div
                                                id="BANK_TRANSFER"
                                                @class([
                                                   'accordion-collapse collapse',
                                                   'show' => old('payment_method') !== null ? intval(old('payment_method')) === $bankTransfer : $setting->default_payment_type === $bankTransfer
                                                ])
                                            >
                                                <div class="accordion-body">
                                                    <div class="d-flex justify-content-between">
                                                        <div>
                                                            @if($setting->payment_image)
                                                                <img src="{{ $setting->payment_image }}" alt="" style="width: 200px" />
                                                            @endif
                                                        </div>
                                                        <div class="">
                                                            @foreach($setting->payment_detail as $key => $detail)
                                                                <p>
                                                                    {{ $key }}: <strong>{{ $detail }}</strong>
                                                                </p>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <h2 class="accordion-header d-flex gap-4 align-items-center">
                                                <input
                                                    type="radio"
                                                    name="payment_method"
                                                    value="{{ $cod }}"
                                                    @checked(old('payment_method') !== null ? intval(old('payment_method')) === $cod : $setting->default_payment_type === $cod)
                                                />
                                                <button
                                                    class="accordion-button collapsed"
                                                    type="button"
                                                    data-bs-toggle="collapse"
                                                    data-bs-target="#COD"
                                                >
                                                    Thanh toán khi nhận hàng (COD)
                                                </button>
                                            </h2>
                                            <div
                                                id="COD"
                                                @class([
                                                    'accordion-collapse collapse',
                                                    'show' => old('payment_method') !== null ? intval(old('payment_method')) === $cod : $setting->default_payment_type === $cod
                                                ])
                                            >
                                                <div class="accordion-body">
                                                   Thanh toán cho người giao hàng khi bạn nhận được hàng
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="order-button-payment mt-20">
                                        <button class="fill-btn" type="submit">
                                             <span class="fill-btn-inner">
                                                <span class="fill-btn-normal">Tiến hành đặt hàng</span>
                                                <span class="fill-btn-hover">Tiến hành đặt hàng</span>
                                             </span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                @else
                    <div class="row justify-content-center">
                        <div class="col-xxl-6 col-xl-6 col-md-6">
                            <div class="error-thumb w-img mb-50">
                                <img src="{{ asset('assets/imgs/work/empty.png') }}" alt="">
                            </div>
                            <div class="error-content text-center">
                                <h2 class="section-title">Chưa có sản phẩm nào để thanh toán!</h2>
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
        </section>
    </main>
</x-layouts.grocery-layout>
