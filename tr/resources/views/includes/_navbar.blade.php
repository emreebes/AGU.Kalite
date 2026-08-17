@php
    $menuItems = \Backpack\MenuCRUD\app\Models\MenuItem::whereNull('parent_id')->get();
@endphp
<div class="site-navbar-wrap js-site-navbar bg-base">
    <div class="container">
        <div class="site-navbar bg-base">
            <div class="row align-items-center">
                <div class="col-5">
                    <h2 class="mb-0"><a href="{{ url('/') }}" class="text-uppercase text-white"><span class="font-weight-bold">{{ $name_prefix }}</span> <span class="font-weight-light">{{ $name_suffix }}</span></a></h2>
                </div>
                <div class="col-7">
                    <nav class="site-navigation text-right" role="navigation">
                        <div class="container">
                            <div class="d-inline-block d-lg-none ml-md-0 mr-auto py-3"><a href="#" class="site-menu-toggle js-menu-toggle text-white"><span class="icon-menu h3"></span></a></div>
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
                                        <li><a href="{{ $link }}">{{ $menuItem->name }}</a></li>
                                    @else
                                        <li class="has-children">
                                            <a href="#">{{ $menuItem->name }}</a>
                                            <ul class="dropdown arrow-top">
                                                @foreach($subMenuItems as $subMenuItem)
                                                    @php
                                                        $link = $subMenuItem->link;
                                                        if (!isset($link)) {
                                                            $page = \Backpack\PageManager\app\Models\Page::whereId($subMenuItem->page_id)->first();
                                                            if(isset($page)) {
                                                                $link = $page->slug;
                                                            }
                                                        }
                                                    @endphp
                                                    <li><a class="text-uppercase" href="{{ $link }}">{{ $subMenuItem->name }}</a></li>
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