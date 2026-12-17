<?php
    $features = \App\Models\Feature::where('status', 'PUBLISHED')->orderBy('sort')->take(4)->get();
    $cnt = count($features);
?>
<div class="site-section first-section">
    <div class="container">
        <div class="row border-responsive justify-content-center">
            <?php $__currentLoopData = $features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="feature-box col-md-6 col-lg-3 mb-4 mb-lg-0 <?php echo e($key < $cnt ? 'border-right' : ''); ?> bg-base" data-aos="fade-up" data-aos-delay="<?php echo e($key*100); ?>">
                    <div class="text-center text-white">
                        <span class="<?php echo e($feature->icon->icon); ?> display-4 d-block mb-3 text-<?php echo e($feature->color); ?>"></span>
                        <h3 class="h4 mb-3 text-white"><?php echo e($feature->title); ?></h3>
                        <p><?php echo e($feature->description); ?></p>
                        <p><a href="<?php echo e($feature->link); ?>" class="btn btn-white text-base px-4">Devamı</a></p>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div><?php /**PATH /Users/emre/kalite_new/kalite/tr/resources/views/includes/features.blade.php ENDPATH**/ ?>