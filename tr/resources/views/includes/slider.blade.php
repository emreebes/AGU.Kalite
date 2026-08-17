@php
    $sliders = \App\Models\Slider::where('status', 'PUBLISHED')->orderBy('sort')->get();
@endphp
<div class="slide-one-item home-slider owl-carousel">
    @foreach ($sliders as $key => $slider)
        @php
            $halign = strtolower($slider->text_horizontal_align);
            $valign = strtolower($slider->text_vertical_align);
            if($valign=='bottom') {
                $valign = 'end';
            }
        @endphp
        <a href="{{ $slider->link }}">
            <div class="site-blocks-cover inner-page overlay" style="background-image: url({{ $slider->image }});" data-aos="fade" data-stellar-background-ratio="0.5">
                <div class="container">
                    <div class="row align-items-{{ $valign }} justify-content-{{ $halign }}">

                        <div class="col-md-12 text-{{ $halign }} mb-5 mt-5">
                            <h1 class="font-secondary font-weight-bold text-white"> {{ $slider->show_title ? $slider->title : ''}}</h1>
                            <h2 class="font-secondary  font-weight-bold text-white-50"> {{ $slider->show_description ? $slider->description : '' }}</h2>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    @endforeach
</div>