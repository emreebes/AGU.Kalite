@extends('layouts.app')

@section('header')

@stop

@section('content')
    @php
        $persons = \App\Models\Person::where('status', 'PUBLISHED')->orderBy('sort', 'asc')->get();
    @endphp
    <div class="site-blocks-cover inner-page-half overlay bg-silver" style="background-image: url({{ url('images/banners/banner.jpg') }});" data-aos="fade" data-stellar-background-ratio="0.5">
        <div class="row align-items-center justify-content-center">
            <div class="col-md-12 text-center" data-aos="fade">
                <h1>KİŞİLER</h1>
                <span class="caption d-block text-white"></span>
            </div>
        </div>
    </div>

    <div class="site-section bg-light">
        <div class="container">
            <div class="row justify-content-center">
                @foreach ($persons as $key => $person)
                    <div class="col-md-6 text-center mb-5" data-aos="fade-up" data-aos-delay="{{ ($key)*10 }}">
                        <img src="{{ $person->image }}" alt="{{ $person->first_name.' '.$person->last_name }}" class="img-fluid rounded w-50 mb-4">
                        <h2 class="h5">{{ $person->first_name.' '.$person->last_name }}</h2>
                        <span class="d-block mb-4">{{ $person->title }}</span>
                        <p class="lead"> {!! isset($person->doctorate) ? '<span class="text-base font-weight-bold">Doktora :</span> '. $person->doctorate : (isset($person->master) ? '<span class="text-base font-weight-bold">Master :</span> ' . $person->master : '') !!}</p>
                        <p class="lead"><span class="text-base font-weight-bold">Araştırma :</span> {!! isset($person->research) ? $person->research : 'Araştırma alanları' !!}</p>
                        <p>
                            @if(isset($person->email))<a class="text-base p-3" href="mailto:{{ $person->email }}"><span class="icon-envelope"></span></a>@endif
                            @if(isset($person->web)) <a class="text-base p-3" href="{{ $person->web }}"><span class="icon-globe"></span></a>@endif
                            @if(isset($person->avesis)) <a class="text-base p-3" href="{{ $person->avesis }}"><span class="icon-university"></span></a>@endif
                            @if(isset($person->research_gate)) <a class="text-base p-3" href="{{ $person->research_gate }}"><span class="ai ai-researchgate font-weight-bold"></span></a>@endif
                            @if(isset($person->linkedin)) <a class="text-base p-3" href="{{ $person->linkedin }}"><span class="icon-linkedin"></span></a>@endif
                            @if(isset($person->facebook)) <a class="text-base p-3" href="{{ $person->facebook }}"><span class="icon-facebook"></span></a>@endif
                            @if(isset($person->twitter)) <a class="text-base p-3" href="{{ $person->twitter }}"><span class="icon-twitter"></span></a>@endif
                            @if(isset($person->video)) <a class="video-btn text-base p-3" data-toggle="modal" href="#" data-src="{{ $person->video }}" data-target="#videoModal"><span class="icon-youtube-play"></span></a>@endif
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@stop

@section('script')

@stop

@section('footer')

@stop