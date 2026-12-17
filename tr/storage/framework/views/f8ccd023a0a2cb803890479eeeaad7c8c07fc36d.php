<?php $__env->startSection('header'); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

    <!-- Sliders-block Begin -->
    <?php echo $__env->make("includes.slider", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <!-- Sliders-block End -->

    <!-- Features-block Begin -->
    <?php echo $__env->make("includes.features", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <!-- Features-block End -->

    <!-- Half-block Begin -->
    <?php echo $__env->make("includes.cards", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <!-- Half-block End -->

    <!-- News-block Begin -->
    <?php echo $__env->make("includes.news", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <!-- Half-block End -->

    <!-- Streams-block Begin -->
    <?php echo $__env->make("includes.streams", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <!-- Streams-block End -->

<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
    <script async src="//platform.twitter.com/widgets.js" charset="utf-8"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('footer'); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/emre/kalite_new/kalite/tr/resources/views/index.blade.php ENDPATH**/ ?>