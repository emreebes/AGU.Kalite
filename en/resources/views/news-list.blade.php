@extends('layouts.app')

@section('header')

@stop

@section('content')
    @php
        $news = \App\Models\News::where('status', 'PUBLISHED')->orderBy('date', 'DESC')->get();
        $df =  new IntlDateFormatter(
                'tr_TR', // string locale
                IntlDateFormatter::NONE, // int date type
                IntlDateFormatter::NONE, // int time type
                'UTC', // string timezone
                IntlDateFormatter::GREGORIAN, // int cal type
                'dd MMMM yyyy EEEE' // string pattern
                );
    @endphp

    <div class="site-blocks-cover inner-page-half overlay bg-silver" style="background-image:  url('images/banners/banner.jpg')" data-aos="fade" data-stellar-background-ratio="0.5">
        <div class="row align-items-center justify-content-center">
            <div class="col-md-12 text-center" data-aos="fade">
                <h1>HABERLER</h1>
            </div>
        </div>
    </div>

    <div class="site-section first-section mt-0" data-aos="fade">
        <div class="container">
            <div class="row mb-5">
                @foreach ($news as $key => $newsItem)
                    <div class="col-md-6 col-lg-4">
                        <div class="media-image">
                            <a href="{{ 'haber/'.$newsItem->slug }}"><img src="{{ isset($newsItem->image) ? $newsItem->image : url('images/img_'.($key+1).'.jpg')  }}" alt="{{ $newsItem->slug }}" class="img-fluid"></a>
                            <div class="media-image-body">
                                <h2 class="font-secondary"><a href="{{ 'haber/'.$newsItem->slug }}">{{ $newsItem->title }}</a></h2>
                                <span class="d-block mb-3">{{ $df->format($newsItem->date) }}</span>
                                <p>{{ $newsItem->description }}</p>
                                <p><a href="{{ 'haber/'.$newsItem->slug }}" class="btn btn-base text-white px-4">Devamı</a></p>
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