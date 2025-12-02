<section class="grocery-trendy pt-100 pb-50">
    <div class="container">
        <div class="grocery-trendy__header">
            <div class="section-title-wrapper-4 mb-40">
                <span class="section-subtitle-4 for-grocery mb-10">Xu hướng</span>
                <h2 class="section-title-4">Sản phẩm mới</h2>
            </div>
        </div>
        <div class="row g-5">
            @foreach($products as $product)
                <div class="col-xxl-3 col-lg-3 col-md-4 col-sm-6 col-6">
                    <x-commons.product-cart :product="$product" :wishlist="$wishlist" />
                </div>
            @endforeach
        </div>
        <div class="grocery-off__item d-flex justify-content-center align-content-center">
            <a class="solid-btn mt-30" href="{{ route('category.index') }}">
                Toàn bộ sản phẩm
                <span><i class="fa-regular fa-angle-right"></i></span>
            </a>
        </div>
    </div>
</section>
