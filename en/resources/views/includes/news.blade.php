@php
    $news = \App\Models\News::where('status', 'PUBLISHED')->orderBy('date', 'DESC')->get();
    $df =  new IntlDateFormatter(
                'tr_TR', // string locale
                IntlDateFormatter::NONE, // int date type
                IntlDateFormatter::NONE, // int time type
                'Europe/Istanbul', // string timezone
                IntlDateFormatter::GREGORIAN, // int cal type
                'dd MMMM YYYY EEEE' // string pattern
                );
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
				<h2 class="h5 mb-4">{{ $newsItem->date->format('d M Y') }}</h2>
                                <p><a href="{{ 'haber/'.$newsItem->slug }}" class="btn btn-base text-white px-4">Devamı</a></p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>