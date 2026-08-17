@extends('layouts.app')

@section('header')

@stop

@section('content')

    <!-- Sliders-block Begin -->
    @include("includes.slider")
    <!-- Sliders-block End -->

    <!-- Features-block Begin -->
    @include("includes.features")
    <!-- Features-block End -->

    <!-- Half-block Begin -->
    @include("includes.cards")
    <!-- Half-block End -->

    <!-- News-block Begin -->
    @include("includes.news")
    <!-- Half-block End -->

    <!-- Streams-block Begin -->
    @include("includes.streams")
    <!-- Streams-block End -->

@stop

@section('script')
    <script async src="//platform.twitter.com/widgets.js" charset="utf-8"></script>
@stop

@section('footer')

@stop