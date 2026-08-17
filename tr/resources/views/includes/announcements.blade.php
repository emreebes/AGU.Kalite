<div class="col-lg-4 col-md-6 text-left mb-3 mb-md-0">
    <h2 class="site-section-heading text-left font-secondary"><a class="text-base" href="{{ url('/duyurular') }}">Duyurular</a></h2>
    <div class="nonloop-block-11 pt-3 owl-carousel">
        @if(count($announcements)==0)
            <div class="d-block block-testimony mx-auto">
                <div>
                    <a class="text-base" href="#">
                        <h2 class="h5 mb-4"><b>TARİH :</b> 01/01/2020</h2>
                        <p><b>KONU :</b> Lorem ipsum dolor sit amet, consectetur adipisicing elit. Alias accusantium qui optio, possimus necessitatibus voluptate aliquam velit nostrum tempora ipsam! (1)</p>
                    </a>
                </div>
            </div>

            <div class="d-block block-testimony mx-auto">
                <div>
                    <a class="text-base" href="#">
                        <h2 class="h5 mb-4"><b>TARİH :</b> 01/01/2020</h2>
                        <p><b>KONU :</b> Alias accusantium qui optio, possimus necessitatibus voluptate aliquam velit nostrum tempora ipsam! (2)</p>
                    </a>
                </div>
            </div>

            <div class="d-block block-testimony mx-auto">
                <div>
                    <a class="text-base" href="#">
                        <h2 class="h5 mb-4"><b>TARİH :</b> 01/01/2020</h2>
                        <p><b>KONU :</b> Lorem ipsum dolor sit amet, consectetur adipisicing elit. (3)</p>
                    </a>
                </div>
            </div>

            <div class="d-block block-testimony mx-auto">
                <div>
                    <a class="text-base" href="#">
                        <h2 class="h5 mb-4"><b>TARİH :</b> 01/01/2020</h2>
                        <p><b>KONU :</b> Lorem ipsum dolor sit amet, consectetur adipisicing elit. Alias accusantium qui optio, possimus necessitatibus voluptate aliquam velit nostrum tempora ipsam! (4)</p>
                    </a>
                </div>
            </div>
        @endif
        @foreach ($announcements as $key => $announcement)
            <div class="d-block block-testimony mx-auto">
                <div>
                    <a class="text-base" href="{{ 'duyuru/'.$announcement->slug }}">
                        <h2 class="h5 mb-4">{{ $announcement->date->format('d M Y') }}</h2>
                        <p>{{ $announcement->title }}</p>
                    </a>
                </div>
            </div>
        @endforeach
    </div>
    <p><a href="{{ url('/duyurular') }}" class="btn btn-base text-white px-4">Tümü</a></p>
</div>