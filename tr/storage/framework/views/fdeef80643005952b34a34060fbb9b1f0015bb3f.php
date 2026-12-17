<div class="col-lg-4 col-md-6 text-left mb-3 mb-md-0">
    <h2 class="site-section-heading text-left font-secondary"><a class="text-base" href="<?php echo e(url('/etkinlikler')); ?>">Etkinlikler</a></h2>
    <div class="nonloop-block-11 pt-3 owl-carousel">
        <?php if(count($events)==0): ?>
            <div class="d-block block-testimony mx-auto">
                <div>
                    <a class="text-base" href="#">
                        <h2 class="h5 mb-4"><b>TARİH :</b> 01/01/2020 - 01/01/2020</h2>
                        <p><b>KONU :</b> Alias accusantium qui optio, possimus necessitatibus voluptate aliquam velit nostrum tempora ipsam!</p>
                        <p><b>YER :</b> Lorem Ipsum 1</p>
                    </a>
                </div>
            </div>

            <div class="d-block block-testimony mx-auto">
                <div>
                    <a class="text-base" href="#">
                        <h2 class="h5 mb-4"><b>TARİH :</b> 01/01/2020 - 01/01/2020</h2>
                        <p><b>KONU :</b> Lorem ipsum dolor sit amet, consectetur adipisicing elit.</p>
                        <p><b>YER :</b> Lorem Ipsum 2</p>
                    </a>
                </div>
            </div>

            <div class="d-block block-testimony mx-auto">
                <div>
                    <a class="text-base" href="#">
                        <h2 class="h5 mb-4"><b>TARİH :</b> 01/01/2020 - 01/01/2020</h2>
                        <p><b>KONU :</b> Lorem ipsum dolor sit amet, consectetur adipisicing elit. Alias accusantium qui optio, possimus necessitatibus voluptate aliquam velit nostrum tempora ipsam!</p>
                        <p><b>YER :</b> Lorem Ipsum 3</p>
                    </a>
                </div>
            </div>

            <div class="d-block block-testimony mx-auto">
                <div>
                    <a class="text-base" href="#">
                        <h2 class="h5 mb-4"><b>TARİH :</b> 01/01/2020 - 01/01/2020</h2>
                        <p><b>KONU :</b> Lorem ipsum dolor sit amet, consectetur adipisicing elit. Alias accusantium qui optio, possimus necessitatibus voluptate aliquam velit nostrum tempora ipsam!</p>
                        <p><b>YER :</b> Lorem Ipsum 4</p>
                    </a>
                </div>
            </div>
        <?php endif; ?>
        <?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="d-block block-testimony mx-auto">
                <div>
                    <a class="text-base" href="<?php echo e('etkinlik/'.$event->slug); ?>">
                        <h2 class="h5 mb-4"><?php echo e($event->begin_date->format('d M Y')); ?> - <?php echo e($event->end_date->format('d M Y')); ?></h2>
                        <p><?php echo e($event->title); ?></p>
                        <p><?php echo e($event->location); ?></p>
                    </a>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <p><a href="<?php echo e(url('/etkinlikler')); ?>" class="btn btn-base text-white px-4">Tümü</a></p>
</div><?php /**PATH /Users/emre/kalite_new/kalite/tr/resources/views/includes/events.blade.php ENDPATH**/ ?>