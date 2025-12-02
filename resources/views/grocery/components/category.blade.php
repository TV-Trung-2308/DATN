<section class="grocery-category pt-100">
    <div class="container">
        <div class="discount-main p-relative">
            <div class="discount-slider-navigation grocery__navigation">
                <button type="button" class="discount-slider-button-prev">
                    <i class="fa-regular fa-angle-left"></i>
                </button>
                <button type="button" class="discount-slider-button-next">
                    <i class="fa-regular fa-angle-right"></i>
                </button>
            </div>
            <div class="row align-items-center">
                <div class="col-xxl-12">
                    <div class="swiper f-category-active">
                        <div class="swiper-wrapper">
                            @foreach($categories as $category)
                                <div class="swiper-slide">
                                    <a href="{{ route('category.index', ['category' => $category->id]) }}">
                                        <div class="grocery-category__item">
                                            <div class="icon">
                                                <img src="{{ $category->image }}" alt="icon">
                                            </div>
                                            <h6>{{ $category->name }}</h6>
                                            <span>{{ $category->products_count }} sản phẩm</span>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
