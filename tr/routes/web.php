<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function(){
    return view('index');
})->name('home');

Route::get('/idari-ve-teknik', function(){
    return view('staff-list');
})->name('staff');

Route::get('/kisi/{slug}', function($slug){
    return view('person-details')->with('slug', $slug);
})->name('person');

Route::get('/haberler', function(){
    return view('news-list');
})->name('news');

Route::get('/haber/{slug}', function($slug){
    return view('news-details')->with('slug', $slug);
})->name('news-detail');

Route::get('/etkinlikler', function(){
    return view('event-list');
})->name('events');

Route::get('/etkinlik/{slug}', function($slug){
    return view('event-details')->with('slug', $slug);
})->name('event-detail');

Route::get('/duyurular', function(){
    return view('announcement-list');
})->name('announcements');

Route::get('/duyuru/{slug}', function($slug){
    return view('announcement-details')->with('slug', $slug);
})->name('announcement-detail');

Route::get('/{slug}', function($slug){
    return view('page-details')->with('slug', $slug);
})->name('page');

Route::get('/cms', function(){
    return redirect('/');
})->name('cms');

Route::group(['prefix' => config('backpack.base.route_prefix'), 'middleware' => ['web', config('backpack.base.middleware_key')]], function () {
    Route::crud('menu-item', 'Admin\MenuItemCrudController');
    Route::crud('announcement', 'Admin\AnnouncementCrudController');
    Route::crud('news', 'Admin\NewsCrudController');
    Route::crud('event', 'Admin\EventCrudController');
    Route::crud('banner', 'Admin\BannerCrudController');
    Route::crud('card', 'Admin\CardCrudController');
    Route::crud('feature', 'Admin\FeatureCrudController');
    Route::crud('person', 'Admin\PersonCrudController');
    Route::crud('slider', 'Admin\SliderCrudController');
});
