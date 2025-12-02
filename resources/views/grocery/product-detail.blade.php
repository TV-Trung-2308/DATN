<x-layouts.grocery-layout>
    <main>
        <div class="breadcrumb__area theme-bg-1 p-relative z-index-11 pt-95 pb-95">
            <div
                class="breadcrumb__thumb"
                data-background="{{ asset('assets/imgs/banner/product-banner.png') }}"
                style="background-repeat: no-repeat; background-size: cover"
            ></div>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xxl-12">
                        <div class="breadcrumb__wrapper text-center">
                            <h2 class="breadcrumb__title">Chi tiết sản phẩm</h2>
                            <div class="breadcrumb__menu">
                                <nav>
                                    <ul>
                                        <li><span><a href="{{ route('home') }}">Trang chủ</a></span></li>
                                        <li><span>Chi tiết sản phẩm</span></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="product__details-area section-space-medium">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xxl-6 col-lg-6">
                        <div class="product__details-thumb-wrapper d-sm-flex align-items-start mr-50">
                            <div class="product__details-thumb-tab mr-20">
                                <nav>
                                    <div class="nav nav-tabs flex-nowrap flex-sm-column" id="nav-tab" role="tablist">
                                        <button
                                            class="nav-link active"
                                            id="img-1-tab"
                                            data-bs-toggle="tab"
                                            data-bs-target="#img-1"
                                            type="button"
                                            role="tab"
                                            aria-controls="img-1"
                                            aria-selected="true"
                                        >
                                            <img src="{{ $product->image }}" alt="product-sm-thumb"
                                                 style="height: 100px; width: 100px; object-fit: cover;">
                                        </button>
                                        @foreach($product->attachments as $key => $attachment)
                                            <button
                                                class="nav-link"
                                                id="img-{{ $key + 2 }}-tab"
                                                data-bs-toggle="tab"
                                                data-bs-target="#img-{{ $key + 2 }}"
                                                type="button"
                                                role="tab"
                                                aria-controls="img-3"
                                                aria-selected="false"
                                            >
                                                <img src="{{ $attachment }}" alt="product-sm-thumb"
                                                     style="height: 100px; width: 100px; object-fit: cover;">
                                            </button>
                                        @endforeach
                                    </div>
                                </nav>
                            </div>
                            <div class="product__details-thumb-tab-content">
                                <div class="tab-content" id="productthumbcontent">
                                    <div class="tab-pane fade show active" id="img-1" role="tabpanel"
                                         aria-labelledby="img-1-tab">
                                        <div class="product__details-thumb-big w-img">
                                            <img src="{{ $product->image }}" alt=""
                                                 style="height: 500px; width: 500px; object-fit: cover;">
                                        </div>
                                    </div>
                                    @foreach($product->attachments as $key => $attachment)
                                        <div class="tab-pane fade" id="img-{{ $key + 2 }}" role="tabpanel"
                                             aria-labelledby="img-{{ $key + 2 }}-tab">
                                            <div class="product__details-thumb-big w-img">
                                                <img src="{{ $attachment }}" alt=""
                                                     style="height: 500px; width: 500px; object-fit: cover;">
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-6 col-lg-6">
                        <div class="product__details-content pr-80">
                            <div class="product__details-top d-sm-flex align-items-center mb-15">
                                @if($product->orders)
                                    <div class="product__details-tag mr-10">
                                        <a href="#">Đã bán <span>{{ number_format($product->orders) }}</span> sản phẩm</a>
                                    </div>
                                @endif
                                @if ($product->quantity)
                                    <div class="product__details-review-count">
                                        <small>Còn lại {{ number_format($product->quantity) }} sản phẩm</small>
                                    </div>
                                @endif
                            </div>
                            <h3 class="product__details-title">{{ $product->name }}</h3>
                            <div class="product__details-price">
                                @if($product->price)
                                    <span class="old-price">{{ number_format($product->price).' VND' }}</span>
                                @endif
                                <span class="new-price">{{ number_format($product->sale_price).' VND' }}</span>
                            </div>
                            <p>{{ $product->short }}</p>

                            <div class="product__details-action mb-35" x-data="{ quantity: 1 }">
                                @if($product->quantity > 0)
                                    <form action="{{ route('cart.store') }}" method="POST" class="d-flex justify-content-between gap-4">
                                        @csrf
                                        <div class="product__quantity">
                                            <div class="product-quantity-wrapper">
                                                <button type="button" class="cart-minus" x-on:click="() => quantity -= (quantity > 1)"><i class="far fa-minus"></i></button>
                                                <input class="cart-input" type="text" name="quantity" :value="quantity" />
                                                <button type="button" class="cart-plus" x-on:click="() => quantity += 1"><i class="far fa-plus"></i></button>
                                            </div>
                                        </div>
                                        <input type="hidden" name="product_id" value="{{ $product->id }}" />
                                        <div class="product__add-cart">
                                            <button type="submit" class="fill-btn cart-btn">
                                                <span class="fill-btn-inner">
                                                    <span class="fill-btn-normal">Thêm vào giỏ hàng<i class="fa-solid fa-basket-shopping"></i></span>
                                                    <span class="fill-btn-hover">Thêm vào giỏ hàng<i class="fa-solid fa-basket-shopping"></i></span>
                                                </span>
                                            </button>
                                        </div>
                                    </form>
                                @else
                                    <button class="border-btn" style="height: 60px">
                                        <span>Hết hàng</span>
                                    </button>
                                @endif
                                <div class="product__add-wish mb-10">
                                    @if($wishlist->contains($product->id))
                                        <form action="{{ route('wishlist.destroy') }}" method="POST">
                                            @method('DELETE')
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}" />
                                            <button type="submit" class="product-action-btn bg-danger product__add-wish-btn">
                                                <i class="fas fa-heart-crack text-white"></i>
                                                <span class="product-tooltip">Xóa khỏi danh sách yêu thích</span>
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('wishlist.store') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}" />
                                            <button type="submit" class="product-action-btn product__add-wish-btn">
                                                <i class="fal fa-heart text-white"></i>
                                                <span class="product-tooltip">Thêm vào danh sách yêu thích</span>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                            <div class="product__details-meta">
                                <div class="sku">
                                    <span>SKU:</span> {{ $product->sku }}
                                </div>
                                <div class="categories">
                                    <span>LOẠI SẢN PHẨM:</span>
                                    <p>
                                        {{ $product->categories->pluck('name')->join(', ') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="product__details-additional-info section-space-medium-top">
                    <div class="row">
                        <div class="col-xxl-3 col-xl-4 col-lg-4">
                            <div class="product__details-more-tab mr-15">
                                <nav>
                                    <div class="nav nav-tabs flex-column " id="productmoretab" role="tablist">
                                        @if(! empty($product->description))
                                            <button
                                                class="nav-link active"
                                                id="nav-description-tab"
                                                data-bs-toggle="tab"
                                                data-bs-target="#nav-description"
                                                type="button"
                                                role="tab"
                                                aria-controls="nav-description"
                                                aria-selected="true"
                                            >
                                                Mô tả sản phẩm
                                            </button>
                                        @endif
                                        @if(! empty($product->information))
                                            <button
                                                class="nav-link {{ empty($product->description) ? 'active' : '' }}"
                                                id="nav-additional-tab"
                                                data-bs-toggle="tab"
                                                data-bs-target="#nav-additional"
                                                type="button"
                                                role="tab"
                                                aria-controls="nav-additional"
                                                aria-selected="true"
                                            >
                                                Thông số sản phẩm
                                            </button>
                                        @endif
                                    </div>
                                </nav>
                            </div>
                        </div>
                        <div class="col-xxl-9 col-xl-8 col-lg-8">
                            <div class="product__details-more-tab-content">
                                <div class="tab-content" id="productmorecontent">
                                    @if(! empty($product->description))
                                        <div class="tab-pane fade show active" id="nav-description" role="tabpanel"
                                              aria-labelledby="nav-description-tab">
                                        <div class="product__details-des">
                                            {!! $product->description !!}
                                        </div>
                                    </div>
                                    @endif
                                    @if(! empty($product->information))
                                        <div class="tab-pane fade {{ empty($product->description) ? 'show active' : '' }}" id="nav-additional" role="tabpanel"
                                             aria-labelledby="nav-additional-tab">
                                            <div class="product__details-info">
                                                <ul>
                                                    @foreach($product->information as $key => $value)
                                                        <li>
                                                            <h4>{{ $key }}</h4>
                                                            <span>{{ $value }}</span>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</x-layouts.grocery-layout>
