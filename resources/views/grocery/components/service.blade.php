<section class="grocery-service pt-100 pb-100">
    <div class="container">
        <div class="row g-5">
            @foreach($setting->services as $item)
                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
                    <div class="grocery-service__item">
                        <div class="fsr-icon">
                            <i class="{{ $item['icon'] }} grocery-clr" style="font-size: 48px"></i>
                        </div>
                        <div class="frs-content">
                            <h6>{{ $item['title'] }}</h6>
                            <p>{{ $item['description'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
