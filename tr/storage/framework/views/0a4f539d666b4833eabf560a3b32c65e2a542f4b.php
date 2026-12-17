<?php
    $sliders = \App\Models\Slider::where('status', 'PUBLISHED')->orderBy('sort')->get();
?>
<div class="slide-one-item home-slider owl-carousel">
    <?php $__currentLoopData = $sliders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $slider): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $halign = strtolower($slider->text_horizontal_align);
            $valign = strtolower($slider->text_vertical_align);
            if($valign=='bottom') {
                $valign = 'end';
            }
        ?>
        <a href="<?php echo e($slider->link); ?>">
            <div class="site-blocks-cover inner-page overlay" style="background-image: url(<?php echo e($slider->image); ?>);" data-aos="fade" data-stellar-background-ratio="0.5">
                <div class="container">
                    <div class="row align-items-<?php echo e($valign); ?> justify-content-<?php echo e($halign); ?>">

                        <div class="col-md-12 text-<?php echo e($halign); ?> mb-5 mt-5">
                            <h1 class="font-secondary font-weight-bold text-white"> <?php echo e($slider->show_title ? $slider->title : ''); ?></h1>
                            <h2 class="font-secondary  font-weight-bold text-white-50"> <?php echo e($slider->show_description ? $slider->description : ''); ?></h2>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div><?php /**PATH /Users/emre/kalite_new/kalite/tr/resources/views/includes/slider.blade.php ENDPATH**/ ?>