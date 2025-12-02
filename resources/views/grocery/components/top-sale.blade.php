<section class="discount-area p-relative section-space">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div class="section-title-wrapper-4 mb-40">
                <span class="section-subtitle-4 for-grocery mb-10">Giá hời</span>
                <h2 class="section-title-4">Sản phẩm đang giảm giá</h2>
            </div>
            <div class="bd-product__filter-style grocery-trendy__tab nav nav-tabs" role="tablist">
                <a class="nav-link active" href="{{ route('category.index', ['sale_off' => true]) }}">Toàn bộ sản phẩm</a>
            </div>
        </div>
        <div class="discount-main p-relative">
            <div class="discount-slider-navigation grocery__navigation">
                <button type="button" class="discount-slider-button-prev"><i class="fa-regular fa-angle-left"></i>
                </button>
                <button type="button" class="discount-slider-button-next"><i class="fa-regular fa-angle-right"></i>
                </button>
            </div>
            <div class="row align-items-center">
                <div class="col-xxl-12">
                    <div class="swiper furuniture-active">
                        <div class="swiper-wrapper">
                            @foreach($products as $product)
                                <div class="swiper-slide">
                                    <x-commons.product-cart :product="$product" :wishlist="$wishlist" />
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
