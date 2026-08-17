@php
    $news = \App\Models\News::where('status', 'PUBLISHED')->get();
@endphp
<div class="site-section ">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <span class="caption d-block mb-2 font-secondary font-weight-bold"></span>
                <h2 class="site-section-heading text-center font-secondary"><a class="text-base" href="{{ url('/haberler') }}">Haberler</a></h2>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 block-13 nav-direction-white">
                <div class="nonloop-block-13 owl-carousel">
                    @foreach ($news as $key => $newsItem)
                        <div class="media-image">
                            <img src="{{ isset($newsItem->image) ? $newsItem->image : url('images/img_'.($key+1).'.jpg')  }}" alt="{{ $newsItem->slug }}" class="img-fluid">
                            <div class="media-image-body">
                                <h2 class="font-secondary">{{ $newsItem->title }}</h2>
                                <p>{{ $newsItem->description }}</p>
                                <p><a href="{{ 'haber/'.$newsItem->slug }}" class="btn btn-base text-white px-4">Devamı</a></p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>