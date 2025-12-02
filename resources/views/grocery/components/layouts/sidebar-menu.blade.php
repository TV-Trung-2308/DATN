<div class="fix">
    <div class="offcanvas__info grocery__offcanvas-info">
        <div class="offcanvas__wrapper">
            <div class="offcanvas__content">
                <div class="offcanvas__top mb-40 d-flex justify-content-between align-items-center">
                    <div class="">
                        <a href="{{ route('home') }}">
                            <img src="{{ $setting->logo }}" alt="logo not found" style="max-height: 80px">
                        </a>
                    </div>
                    <div class="offcanvas__close">
                        <button class="grocery-bg">
                            <i class="fal fa-times"></i>
                        </button>
                    </div>
                </div>
                <div class="offcanvas__search mb-25">
                    <form action="{{ route('category.index') }}">
                        <input type="text" name="search" placeholder="Tên sản phẩm ...">
                        <button type="submit"><i class="far fa-search"></i></button>
                    </form>
                </div>
                <div class="mobile-menu fix mb-40"></div>
                <div class="offcanvas__contact mt-30 mb-20">
                    <h4>{{ $setting->contact_label }}</h4>
                    <ul>
                        @foreach($setting->contact_links as $item)
                            <li class="d-flex align-items-center">
                                <div class="offcanvas__contact-icon mr-15">
                                    @if ($item['icon'])
                                        <i class="{{ $item['icon'] }}"></i>
                                    @endif
                                </div>
                                <div class="offcanvas__contact-text">
                                    <a class="grocery-clr-hover" target="_blank" href="{{ $item['link'] ?? '#' }}">{{ $item['value'] }}</a>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="offcanvas__social">
                    <ul>
                        @foreach($setting->social_networks as $item)
                            <li><a target="_blank" href="{{ $item['link'] ?? '#' }}"><i class="{{ $item['icon'] }}"></i></a></li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="offcanvas__overlay"></div>
<div class="offcanvas__overlay-white"></div>
