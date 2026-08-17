@extends('layouts.app')

@section('header')

@stop

@section('content')
    @php
        $persons = \App\Models\Person::where('status', 'PUBLISHED')->where('type', 'FACULTY')->orderBy('sort', 'asc')->get();
    @endphp
    <div class="site-blocks-cover inner-page-half overlay bg-silver" style="background-image: url({{ url('images/banners/banner.jpg') }});" data-aos="fade" data-stellar-background-ratio="0.5">
        <div class="row align-items-center justify-content-center">
            <div class="col-md-12 text-center" data-aos="fade">
                <h1>AKADEMİK KADRO</h1>
                <span class="caption d-block text-white"></span>
            </div>
        </div>
    </div>

    <div class="site-section bg-light">
        <div class="container">
            <div class="row justify-content-left">
                @foreach ($persons as $key => $person)
                        <div class="col-md-6 text-left mb-5" data-aos="fade-up" data-aos-delay="100">
                            <div class="row">
                                <div class="col-md-5 m-0">
                                    <img src="{{ $person->image }}" alt="{{ $person->title.' '.$person->first_name.' '.$person->last_name }}" class="img-fluid">
                                </div>
                                <div class="col-md-7 m-0">
                                    <h2 class="h5">{{ $person->title.' '.$person->first_name.' '.$person->last_name }}</h2>
                                    <span class="d-block mb-4">{{ $person->position }}</span>
                                    <p class="lead"> {!! isset($person->doctorate) ? '<span class="text-base font-weight-bold">Doktora :</span> '. $person->doctorate : (isset($person->master) ? '<span class="text-base font-weight-bold">Master :</span> ' . $person->master : '') !!}</p>
                                    <p class="lead"><span class="text-base font-weight-bold">Araştırma :</span> {!! isset($person->research) ? $person->research : 'Araştırma alanları' !!}</p>
                                    @if(isset($person->email))<p class="lead"><span class="text-base font-weight-bold">E-mail :</span> <a href="{{ 'mailto:'. $person->email }}">{{ $person->email }}</a></p>@endif
                                    @if(isset($person->web))<p class="lead"><span class="text-base font-weight-bold">Kişisel Web Sayfası :</span> <a href="{{ $person->web }}">{{ $person->web }}</a></p>@endif
                                    @if(isset($person->avesis))<p class="lead"><span class="text-base font-weight-bold">AVES Sayfası :</span> <a href="{{ $person->avesis }}">{{ $person->avesis }}</a></p>@endif
                                </div>
                            </div>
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