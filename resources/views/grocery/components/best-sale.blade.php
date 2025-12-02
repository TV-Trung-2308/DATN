<section class="grocery-seller pb-100">
    <div class="container">
        <div class="section-title-wrapper-4 mb-40">
            <span class="section-subtitle-4 for-grocery mb-10">Quan tâm</span>
            <h2 class="section-title-4">Sản phẩm bán chạy</h2>
        </div>
        <div class="row g-5">
            @foreach($products as $product)
                <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="grocery-seller__item">
                        <div class="fs-image w-25">
                            <img src="{{ $product->image }}" alt="">
                        </div>
                        <div class="fs-content w-75 overflow-hidden">
                            <h5 style="min-height: 50px">
                                <a href="{{ route('product.show', $product->slug ?? '') }}" class="text-capitalize">{{ $product->name }}</a>
                            </h5>
                            <span>Đã bán: {{ $product->orders }}</span>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="product-old-price">Còn lại: {{ $product->quantity }}</div>
                                <div class="d-flex align-items-center gap-2 fs-6 text-white">
                                    @foreach($product->categories as $category)
                                        <div class="grocery-bg px-2 rounded-5">{{ $category->name }}</div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
