<?php
    $card_left = \App\Models\Card::where('status', 'PUBLISHED')->where('position', 'LEFT')->first();
    if (!isset($card_left)) {
        $card_left = new \App\Models\Card();
    }
    $card_right = \App\Models\Card::where('status', 'PUBLISHED')->where('position', 'RIGHT')->first();
    if (!isset($card_right)) {
        $card_right = new \App\Models\Card();
    }
?>
<div class="container">
    <div class="site-half">
        <div class="img-bg-1" style="background-image: url(<?php echo e($card_left->image); ?>);" data-aos="fade"></div>
        <div class="container">
            <div class="row no-gutters align-items-stretch">
                <div class="col-lg-5 ml-lg-auto py-5">
                    <span class="caption d-block mb-2 font-secondary font-weight-bold"></span>
                    <h2 class="site-section-heading font-secondary mb-5"><?php echo e($card_right->title); ?></h2>
                    <p><?php echo e($card_right->description); ?></p>
                    <p><a href="<?php echo e($card_right->link); ?>" class="btn btn-base text-white px-4">Devamı</a></p>
                </div>
            </div>
        </div>
    </div>
    <div class="site-half block">
        <div class="img-bg-1 right" style="background-image: url(<?php echo e($card_right->image); ?>);" data-aos="fade"></div>
        <div class="container">
            <div class="row no-gutters align-items-stretch">
                <div class="col-lg-5 mr-lg-auto py-5">
                    <span class="caption d-block mb-2 font-secondary font-weight-bold"></span>
                    <h2 class="site-section-heading font-secondary mb-5"><?php echo e($card_left->title); ?></h2>
                    <p><?php echo e($card_left->description); ?></p>
                    <p><a href="<?php echo e($card_left->link); ?>" class="btn btn-base text-white px-4">Devamı</a></p>
                </div>
            </div>
        </div>
    </div>
</div><?php /**PATH /Users/emre/kalite_new/kalite/tr/resources/views/includes/cards.blade.php ENDPATH**/ ?>