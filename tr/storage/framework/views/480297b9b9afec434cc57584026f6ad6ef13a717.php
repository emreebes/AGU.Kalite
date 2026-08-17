<?php $__env->startSection('header'); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $page = \Backpack\PageManager\app\Models\Page::where('slug', $slug)->first();
    ?>
    <div class="site-blocks-cover inner-page-half overlay bg-silver" style="background-image: url(<?php echo e(url('images/banners/banner.jpg')); ?>);" data-aos="fade" data-stellar-background-ratio="0.5">
        <div class="row align-items-center justify-content-center">
            <div class="col-md-12 text-center" data-aos="fade">
                <h1><?php echo e($page->title); ?></h1>
                <span class="caption d-block text-white"></span>
            </div>
        </div>
    </div>

    <div class="site-section first-section mt-0">
        <div class="container">
            <div class="row">
                <div class="col-md-12 blog-content">
                    <?php echo $page->content; ?>

                    <div class="pt-5" style="display: none">
                        <p>KATEGORİLER:  <a href="#">EĞİTİM</a>, <a href="#">BAŞARI</a>  TAGS: <a href="#">#egitim</a>, <a href="#">#basari</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('footer'); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/kalite-tr/resources/views/page-details.blade.php ENDPATH**/ ?>