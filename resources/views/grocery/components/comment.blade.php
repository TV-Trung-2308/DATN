<section class="grocery-testimonial section-space theme-bg-2">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between flex-wrap mb-40">
            <div class="section-title-wrapper-4">
                <span class="section-subtitle-4 for-grocery mb-10">Đánh giá</span>
                <h2 class="section-title-4">Khách hàng phản hồi</h2>
            </div>
            <div class="navigation__wrapprer">
                <div class="common-slider-navigation">
                    <button class="testimonial-button-prev"><i class="fa-regular fa-arrow-left"></i></button>
                    <button class="testimonial-button-next"><i class="fa-regular fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
        <div class="swiper testimonial-active-3">
            <div class="swiper-wrapper">
                @foreach($setting->comments as $item)
                    <div class="swiper-slide">
                        <div class="grocery-testimonial__item">
                            <div class="ft-head">
                                <div class="ft-info">
                                    <div class="fs-rating">
                                        @for($index = 1; $index <= 5; $index++)
                                            @if($index <= $item['stars'])
                                                <i class="fas fa-star"></i>
                                            @else
                                                <i class="fal fa-star"></i>
                                            @endif
                                        @endfor
                                    </div>
                                    <h5>{{ $item['name'] }}</h5>
                                    <span>{{ $item['job_title'] }}</span>
                                </div>
                                <i class="fas fa-quote-right grocery-clr" style="font-size: 52px"></i>
                            </div>
                            <p>{{ $item['comment'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
