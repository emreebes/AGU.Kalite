@php
    $events = \App\Models\Event::where('status', 'PUBLISHED')->get();
    $announcements = \App\Models\Announcement::where('status', 'PUBLISHED')->get();
    $twitter = Config::get('settings.twitter');
@endphp
<div class="py-5 bg-silver">
    <div class="container">
        <div class="row align-items-top justify-content-center text-base">
            @include("includes.tweets")
            @include("includes.events")
            @include("includes.announcements")
        </div>
    </div>
</div>