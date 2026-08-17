@extends('layouts.app')

@section('header')

@stop

@section('content')
    @php
        $persons = \App\Models\Person::where('status', 'PUBLISHED')->where('type', 'STAFF')->orderBy('sort', 'asc')->get();
    @endphp
    <div class="site-blocks-cover inner-page-half overlay bg-silver" style="background-image: url({{ url('images/banners/banner.jpg') }});" data-aos="fade" data-stellar-background-ratio="0.5">
        <div class="row align-items-center justify-content-center">
            <div class="col-md-12 text-center" data-aos="fade">
                <h1>İDARİ VE TEKNİK KADRO</h1>
                <span class="caption d-block text-white"></span>
            </div>
        </div>
    </div>

    <div class="site-section bg-light">
        <div class="container">
            <div class="row justify-content-left">
                @foreach ($persons as $key => $person)
                        <div class="col-md-6 text-left mb-5" data-aos="fade-up" data-aos-delay="100">
                            <h2 class="h5">{{ $person->title.' '.$person->first_name.' '.$person->last_name }}</h2>
                            <span class="d-block mb-4">{{ $person->position }}</span>
                            @if(isset($person->email))<p class="lead"><span class="text-base font-weight-bold">E-mail :</span> <a href="{{ 'mailto:'. $person->email }}">{{ $person->email }}</a></p>@endif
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