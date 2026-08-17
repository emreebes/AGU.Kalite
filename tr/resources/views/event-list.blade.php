@extends('layouts.app')

@section('header')

@stop

@section('content')
    @php
        $events = \App\Models\Event::where('status', 'PUBLISHED')->orderBy('begin_date', 'DESC')->get();
        $df =  new IntlDateFormatter(
                'tr_TR', // string locale
                IntlDateFormatter::NONE, // int date type
                IntlDateFormatter::NONE, // int time type
                'UTC', // string timezone
                IntlDateFormatter::GREGORIAN, // int cal type
                'dd MMMM YYYY EEEE' // string pattern
                );
    @endphp

    <div class="site-blocks-cover inner-page-half overlay bg-silver" style="background-image:  url('images/banners/banner.jpg')" data-aos="fade" data-stellar-background-ratio="0.5">
        <div class="row align-items-center justify-content-center">
            <div class="col-md-12 text-center" data-aos="fade">
                <h1>ETKİNLİKLER</h1>
            </div>
        </div>
    </div>

    <div class="site-section first-section mt-0" data-aos="fade">
        <div class="container">
            <div class="row mb-5">
                @foreach ($events as $key => $eventItem)
                    <div class="col-md-6 col-lg-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                        <a class="text-base" href="{{ 'etkinlik/'.$eventItem->slug }}">
                            <h2 class="h5 mb-4">{{ $df->format($eventItem->begin_date) }} - {{ $df->format($eventItem->end_date) }}</h2>
                            <p>{{ $eventItem->title }}</p>
                            <p>{{ $eventItem->location }}</p>
                        </a>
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