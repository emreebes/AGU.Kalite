@php
    $features = \App\Models\Feature::where('status', 'PUBLISHED')->orderBy('sort')->take(4)->get();
    $cnt = count($features);
@endphp
<div class="site-section first-section">
    <div class="container">
        <div class="row border-responsive justify-content-center">
            @if(count($features)==0)
                <div class="feature-box col-md-6 col-lg-3 mb-4 mb-lg-0 border-right bg-base" data-aos="fade-up" data-aos-delay="">
                    <div class="text-center text-white">
                        <span class="flaticon-money-bag-with-dollar-symbol display-4 d-block mb-3 text-yellow"></span>
                        <h3 class="text-uppercase h4 mb-3 text-white">Lorem Ipsum 1</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eaque, nobis?</p>
                    </div>
                </div>
                <div class="feature-box col-md-6 col-lg-3 mb-4 mb-lg-0 border-right bg-base" data-aos="fade-up" data-aos-delay="100">
                    <div class="text-center text-white">
                        <span class="flaticon-bar-chart display-4 d-block mb-3 text-red"></span>
                        <h3 class="text-uppercase h4 mb-3 text-white">Lorem Ipsum 2</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eaque, nobis?</p>
                    </div>
                </div>
                <div class="feature-box col-md-6 col-lg-3 mb-4 mb-lg-0 border-right bg-base" data-aos="fade-up" data-aos-delay="200">
                    <div class="text-center text-white">
                        <span class="flaticon-medal display-4 d-block mb-3 text-blue"></span>
                        <h3 class="text-uppercase h4 mb-3 text-white">Lorem Ipsum 3</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eaque, nobis?</p>
                    </div>
                </div>
                <div class="feature-box col-md-6 col-lg-3 mb-4 mb-lg-0 bg-base" data-aos="fade-up" data-aos-delay="300">
                    <div class="text-center text-white">
                        <span class="flaticon-box display-4 d-block mb-3 text-green"></span>
                        <h3 class="text-uppercase h4 mb-3 text-white">Lorem Ipsum 4</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eaque, nobis?</p>
                    </div>
                </div>
            @endif
            @foreach ($features as $key => $feature)
                <div class="feature-box col-md-6 col-lg-3 mb-4 mb-lg-0 {{ $key < $cnt ? 'border-right' : '' }} bg-base" data-aos="fade-up" data-aos-delay="">
                    <div class="text-center text-white">
                        <span class="{{ $feature->icon->icon }} display-4 d-block mb-3 text-{{ $feature->color }}"></span>
                        <h3 class="text-uppercase h4 mb-3 text-white">{{ $feature->title }}</h3>
                        <p>{{ $feature->description }}</p>
                        <p><a href="{{ $feature->link }}" class="btn btn-white text-base px-4">Devamı</a></p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>