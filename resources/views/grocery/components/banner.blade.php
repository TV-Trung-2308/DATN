<section
    class="banner-4 p-relative grocery-banner-area fix bg-image"
    data-background="{{asset('assets/imgs/grocery/banner/bg.png')}}"
    data-bg-color="#F8FBF0;"
>
    <div class="swiper banner-active-grocery">
        <div class="swiper-wrapper">
            @foreach($banners as $banner)
                <div class="swiper-slide">
                    <div class="banner-item-4 d-flex align-items-center">
                        <div class="container">
                            <div class="row g-5 align-self-center">
                                <div class="col-xxl-6 col-lg-6">
                                    <div class="banner-content-4 grocery__content">
                                        @if(isset($banner->name))
                                            <span>{{ $banner->name }}</span>
                                        @endif
                                        <h2 class="banner-title-4">{{ $banner->description }}</h2>
                                        @if(isset($banner->label) && isset($banner->link))
                                            <div class="banner-btn-wrapper grocery__btn-group mt-50">
                                                <a class="solid-btn" href="{{ $banner->link }}">
                                                    {{ $banner->label }}
                                                    <span><i class="fa-regular fa-angle-right"></i></span>
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-xxl-6 col-lg-6">
                                    <div class="banner-thumb-wrapper-4 p-relative">
                                        <div class="banner-thumb-4">
                                            <img src="{{ $banner->image }}" alt="image">
                                        </div>
                                        <div class="banner-discout-tag">
                                            @if(isset($banner->discount))
                                                <span
                                                    class="fs-1 fw-bold text-white grocery-bg rounded-5 p-3">{{ $banner->discount }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <!-- If we need pagination -->
        <div class="banner-dot-inner">
            <div class="banner-dot"></div>
        </div>
    </div>
</section>
