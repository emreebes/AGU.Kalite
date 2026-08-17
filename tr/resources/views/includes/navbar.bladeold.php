@php
    $menuItems = \Backpack\MenuCRUD\app\Models\MenuItem::whereNull('parent_id')->orderBy('lft')->get();
@endphp
<div class="header-top mb-0">
    <div class="container">
        <div class="row">
            <div class="col-md-12 m-0 text-right">
                <div id="header-top-second" class="clearfix">
                    <ul class="header-top-dropdown list-inline" style="height:10px">
                        <li class="btn-group dropdown mr-5">
                            <a href="http://sis.agu.edu.tr/" target="_blank" class="header-top-link font-secondary " style="color:#b82920" title="AGU Ogrenci Bilgi Sistemi"><i class="fa fa-graduation-cap fa-university"></i> <span class="font-secondary">ÖĞRENCİ BİLGİ SİSTEMİ</span></a>
                        </li>
                        <li class="btn-group dropdown mr-5">
                            <a href="http://canvas.agu.edu.tr/" target="_blank" class="header-top-link " style="color:#b82920" title="AGU Canvas"><i class="fa fa-graduation-cap fa-university"></i> <span class="font-secondary">Canvas</span></a>
                        </li>
                        <li class="btn-group dropdown mr-5">
                            <a href="http://library.agu.edu.tr" target="_blank" class="header-top-link font-secondary " style="color:#b82920" title="AGÜ Kütüphane"><i class="fa fa-book"></i> <span class="font-secondary">KÜTÜPHANE</span></a>
                        </li>
                        <li class="btn-group dropdown mr-5">
                            <a href="http://booked.agu.edu.tr/Web/view-calendar.php" target="_blank" class="header-top-link font-secondary " style="color:#b82920" title="AGÜ Booked"><i class="fa fa-book"></i> <span class="font-secondary">REZERVASYON</span></a>
                        </li>
                        <li class="btn-group dropdown mr-5">
                            <a href="https://posta.agu.edu.tr/" target="_blank" class="header-top-link font-secondary " style="color:#b82920" title="AGÜ E-post"><i class="fa fa-envelope"></i> <span class="font-secondary">Web Mail</span></a>
                        </li>
                        <li class="btn-group dropdown language active-lang mr-3">

                            <a href="https://kalite.agu.edu.tr" class="header-top-link font-secondary " style="color:#b82920" title="Türkçe"><span class="font-secondary">TR</span></a>
                        </li>
                        <li class="btn-group dropdown language">
                            <a href="https://kalite-en.agu.edu.tr" class="header-top-link font-secondary " style="color:#b82920" title="English"><span class="font-secondary">EN</span></a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="site-navbar-wrap js-site-navbar border-bottom bg-base pt-0 pb-3">
    <div class="container">
        <div class="site-navbar bg-base">
            <div class="row align-items-end">
                <div class="col-1">
                    <a href="{{ url('/') }}">
                        <img src="{{ asset('images/logo/white2.svg') }}" class="site-logo" style="max-width: 180px">
                    </a>
                </div>
                <div class="col-11">
                    <nav class="site-navigation text-right" role="navigation">
                        <div class="container">
                            <div class="d-inline-block d-lg-none ml-md-0 mr-auto py-3"><a href="#" class="site-menu-toggle js-menu-toggle text-white"><span class="icon-menu h3 text-white"></span></a></div>
                            <ul class="site-menu js-clone-nav d-none d-lg-block">
                                <li class="active" style="display: none"><a href="{{ url('/') }}"><span class="flaticon-medal"></span></a></li>
                                @foreach($menuItems as $key => $menuItem)
                                    @php
                                        $dropdown = null;
                                        $link = $menuItem->link;
                                        $subMenuItems = \Backpack\MenuCRUD\app\Models\MenuItem::where('parent_id', $menuItem->id)->orderBy('lft')->get();
                                        if (isset($subMenuItems) && count($subMenuItems) > 0) {
                                            $page = \Backpack\PageManager\app\Models\Page::whereId($menuItem->page_id)->first();
                                            if(isset($page)) {
                                                $link = $page->slug;
                                            }
                                            $dropdown = 'dropdown';
                                        }
                                    @endphp
                                    @if(!isset($dropdown))
                                        <li><a class="text-nowrap" href="{{ isset($link) ? url($link) : '#' }}">{{ $menuItem->name }}</a></li>
                                    @else
                                        <li class="has-children">
                                            <a>{{ $menuItem->name }}</a>
                                            <ul class="dropdown arrow-top">
                                                @foreach($subMenuItems as $subMenuItem)
                                                    @php
														$subMenu = null;
                                                        $link = $subMenuItem->link;
                                                        if (!isset($link)) {
                                                            $page = \Backpack\PageManager\app\Models\Page::whereId($subMenuItem->page_id)->first();
                                                            if(isset($page)) {
                                                                $link = $page->slug;
                                                            }
                                                        }
														$subSubMenuItems = \Backpack\MenuCRUD\app\Models\MenuItem::where('parent_id', $subMenuItem->id)->orderBy('lft')->get();
				                                        if (isset($subSubMenuItems) && count($subSubMenuItems) > 0) {
				                                            $page = \Backpack\PageManager\app\Models\Page::whereId($menuItem->page_id)->first();
				                                            if(isset($page)) {
				                                                $link = $page->slug;
				                                            }
				                                            $subMenu = 'subMenu';
				                                        }
                                                    @endphp
													@if(!isset($subMenu))
                                                    <li><a class="text-nowrap" href="{{ isset($link) ? url($link) : '#' }}">{{ $subMenuItem->name }}</a></li>
													@else
								                        <li class="has-children">
								                          <a>{{ $subMenuItem->name }}</a>
								                          <ul class="dropdown">
															@foreach($subSubMenuItems as $subSubMenuItem)
																@php
		                                                        	$link = $subSubMenuItem->link;
																	if (!isset($link)) {
		                                                            	$page = \Backpack\PageManager\app\Models\Page::whereId($subSubMenuItem->page_id)->first();
																		if(isset($page)) {
		                                                                	$link = $page->slug;
		                                                            	}
		                                                        	}
																@endphp
								                            	<li><a href="{{ isset($link)?url($link):'#' }}">{{ $subSubMenuItem->name }}</a></li>
															@endforeach
								                          </ul>
								                        </li>
													@endif
                                                @endforeach
                                            </ul>
                                        </li>
                                    @endif
                                @endforeach
                                <li style="display: none"><a href="#">İletişim</a></li>
                            </ul>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid bg-base">
    <div class="container">
        <div class="row align-items-center text-white pt-3 pb-3">
            <div class="col-12">
                <h2 class="mb-0"><a href="{{ url('/') }}" class="text-white"><span class="font-weight-bold">{{ $name_prefix }}</span> <span class="font-weight-light">{{ $name_suffix }}</span></a></h2>
            </div>
        </div>
    </div>
</div>