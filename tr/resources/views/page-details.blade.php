@extends('layouts.app')

@section('header')

@stop

@section('content')
    @php
        $page = \Backpack\PageManager\app\Models\Page::where('slug', $slug)->first();
    @endphp
    <div class="site-blocks-cover inner-page-half overlay bg-silver" style="background-image: url({{ url('images/banners/banner.jpg') }});" data-aos="fade" data-stellar-background-ratio="0.5">
        <div class="row align-items-center justify-content-center">
            <div class="col-md-12 text-center" data-aos="fade">
                <h1>{{ $page->title }}</h1>
                <span class="caption d-block text-white"></span>
            </div>
        </div>
    </div>

    <div class="site-section first-section mt-0">
        <div class="container">
            <div class="row">
                <div class="col-md-12 blog-content">
                    {!! $page->content !!}
                    <div class="pt-5" style="display: none">
                        <p>KATEGORİLER:  <a href="#">EĞİTİM</a>, <a href="#">BAŞARI</a>  TAGS: <a href="#">#egitim</a>, <a href="#">#basari</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('script')

@stop

@section('footer')

@stop