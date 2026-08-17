@php
    $features = \App\Models\Feature::where('status', 'PUBLISHED')->orderBy('sort')->take(4)->get();
    $cnt = count($features);
@endphp
<div class="site-section first-section">
    <div class="container">
        <div class="row border-responsive justify-content-center">
            @foreach ($features as $key => $feature)
                <div class="feature-box col-md-6 col-lg-3 mb-4 mb-lg-0 {{ $key < $cnt ? 'border-right' : '' }} bg-base" data-aos="fade-up" data-aos-delay="{{ $key*100 }}">
                    <div class="text-center text-white">
                        <span class="{{ $feature->icon->icon }} display-4 d-block mb-3 text-{{ $feature->color }}"></span>
                        <h3 class="h4 mb-3 text-white">{{ $feature->title }}</h3>
                        <p>{{ $feature->description }}</p>
                        <p><a href="{{ $feature->link }}" class="btn btn-white text-base px-4">Devamı</a></p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>