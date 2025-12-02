<footer class="footer-bg">
    <div class="footer-area section-space-medium">
        <div class="footer-style-4">
            <div class="container">
                <div class="footer-grid-3">
                    <div class="footer-widget-4">
                        <div class="footer-logo mb-35">
                            <a href="{{ route('home') }}">
                                <img src="{{ $setting->logo }}" alt="logo not found">
                            </a>
                        </div>
                        <p>{{ $setting->description }}</p>
                        <div class="theme-social">
                            @foreach($setting->social_networks as $item)
                                <a class="grocery-bg-hover" target="_blank" href="{{ $item['link'] ?? '#' }}"><i class="{{ $item['icon'] }}"></i></a>
                            @endforeach
                        </div>
                    </div>
                    <div class="footer-widget-4">
                        <div class="footer-widget-title">
                            <h4>{{ $setting->first_footer_label }}</h4>
                        </div>
                        <div class="footer-link">
                            <ul>
                                @foreach($setting->first_footer_links as $item)
                                    <li>
                                        <a href="{{ $item['link'] }}">{{ $item['label'] }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <div class="footer-widget-4">
                        <div class="footer-widget-title">
                            <h4>{{ $setting->second_footer_label }}</h4>
                        </div>
                        <div class="footer-link">
                            <ul>
                                @foreach($setting->second_footer_links as $item)
                                    <li>
                                        <a href="{{ $item['link'] }}">{{ $item['label'] }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <div class="footer-widget footer-col-4">
                        <div class="footer-widget-title">
                            <h4>{{ $setting->contact_label }}</h4>
                        </div>
                        <div class="footer-info mb-35">
                            @foreach($setting->contact_links as $item)
                                <div class="footer-info-item d-flex align-items-start mt-20">
                                    @if($item['icon'])
                                        <div class="footer-info-icon mr-20">
                                            <i class="{{ $item['icon'] }} grocery-icon"></i>
                                        </div>
                                    @endif
                                    <div class="footer-info-text">
                                        <a class="grocery-clr-hover" target="_blank" href="{{ $item['link'] ?? '#' }}">{{ $item['value'] }}</a>
                                        <p>{{ $item['description'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="footer-copyright-area b-t">
            <div class="footer-copyright-wrapper">
                <div class="footer-copyright-text">
                    <p class="mb-0">{{ $setting->footer_copyright }}</p>
                </div>
                <div class="footer-payment d-flex align-items-center gap-2">
                    @foreach($setting->footer_payment_services as $item)
                        <div class="footer-payment-item mb-0 mr-20">
                            <img src="{{ $item['link_image'] }}" alt="" style="height: 40px;">
                        </div>
                    @endforeach
                </div>
                <div class="footer-conditions">
                    <ul>
                        @foreach($setting->footer_links as $item)
                            <li>
                                <a class="grocery-clr-hover" target="_blank" href="{{ $item['link'] ?? '#' }}">{{ $item['label'] }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</footer>
