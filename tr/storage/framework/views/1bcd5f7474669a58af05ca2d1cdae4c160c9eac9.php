<?php
    $events = \App\Models\Event::where('status', 'PUBLISHED')->get();
    $announcements = \App\Models\Announcement::where('status', 'PUBLISHED')->get();
    $twitter = Config::get('settings.twitter');
?>
<div class="py-5 bg-silver">
    <div class="container">
        <div class="row align-items-top justify-content-center text-base">
            <?php echo $__env->make("includes.tweets", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php echo $__env->make("includes.events", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php echo $__env->make("includes.announcements", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
    </div>
</div><?php /**PATH /Users/emre/kalite_new/kalite/tr/resources/views/includes/streams.blade.php ENDPATH**/ ?>