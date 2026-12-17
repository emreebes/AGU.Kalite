<?php
    $name_prefix = Config::get('settings.name_prefix');
    $name_middle = Config::get('settings.name_middle');
    $name_suffix = Config::get('settings.name_suffix');
    $title = trim($name_prefix.' '.$name_middle).' '.$name_suffix;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo e($title); ?> | Abdullah Gül Üniversitesi</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="keywords" content="<?php echo e($title); ?>,kalite,Third Generaiton University,3. Nesil Üniversite,Study in Turkey,Best University Turkey,Top Universities Turkey,Best Turkish Universities,Top Colleges in Turkey,Scholarship Turkey,PhD in Turkey,Master in Turkey,Bachelor in Turkey,University Fees Turkey,Graduate Programs,Undergraduate Programs,Kayseri Cappadocia" />
    <meta name="google-site-verification" content="erPBStAexEtaH1cf-YKGCHalB-aEKFpduJN2gCjdQwA" />
    <meta name="googlebot" content="nosnippet,noarchive">
	<meta name="googlebot-news" content="nosnippet,noarchive">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-touch-fullscreen" content="yes">
    <meta name="theme-color" content="#ffffff">
    <meta property="og:locale" content="tr_TR">
    <meta property="og:type" content="article">
    <meta property="og:title" content="<?php echo e($title); ?> | Abdullah Gül Üniversitesi">
    <meta property="og:description" content="<?php echo e($title); ?>, Abdullah Gül Üniversitesi">
    <meta property="og:url" content="https://kalite.agu.edu.tr">
    <meta property="og:site_name" content="kalite.agu.edu.tr">
    <meta property="og:image" content="<?php echo e(asset('images/logo/white2.svg')); ?>" />
    <meta property="og:image:alt" content="<?php echo e($title); ?>" />
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="<?php echo e($title); ?> | Abdullah Gül Üniversitesi">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <link href="<?php echo e(asset('images/icons/favicon.png')); ?>" rel="icon" type="image/x-icon"/>
    <link href="<?php echo e(asset('images/icons/favicon.png')); ?>" rel="shortcut icon" type="images/x-icon"  />
    <link href="<?php echo e(asset('images/icons/apple-touch-icon-1.png')); ?>" rel="apple-touch-icon-precomposed" />
    <link href="<?php echo e(asset('images/icons/apple-touch-icon-2.png')); ?>" rel="apple-touch-icon-precomposed" sizes="72×72" />
    <link href="<?php echo e(asset('images/icons/apple-touch-icon-3.png')); ?>" rel="apple-touch-icon-precomposed" sizes="114×114" />
    <link rel="stylesheet" href="<?php echo e(asset('fonts/icomoon/style.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('fonts/academicons/css/academicons.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/bootstrap.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/magnific-popup.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/jquery-ui.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/owl.carousel.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/owl.theme.default.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/bootstrap-datepicker.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/animate.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('fonts/flaticon/font/flaticon.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/aos.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
    
</head>
<body>

<div id="overlayer" style="display: none"></div>
<div class="loader" style="display: none">
    <div class="spinner-border text-base" role="status">
        <span class="sr-only">Yükleniyor...</span>
    </div>
</div>

<div class="site-wrap">
    <!-- Mobile-menu Begin -->
    <?php echo $__env->make("includes.mobile-menu", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <!-- Mobile-menu Begin -->

    <!-- Navbar Begin -->
    <?php echo $__env->make("includes.navbar", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <!-- Navbar Begin -->

    <!-- Content Begin -->
    <?php echo $__env->yieldContent("content"); ?>
    <!-- Content End -->

    <!-- Footer Begin -->
    <?php echo $__env->make("includes.footer", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <!-- Footer End -->
</div>
<!-- Scripts Begin -->
<script src="<?php echo e(asset('js/jquery-3.3.1.min.js')); ?>"></script>
<script src="<?php echo e(asset('js/jquery-migrate-3.0.1.min.js')); ?>"></script>
<script src="<?php echo e(asset('js/jquery-ui.js')); ?>"></script>
<script src="<?php echo e(asset('js/popper.min.js')); ?>"></script>
<script src="<?php echo e(asset('js/bootstrap.min.js')); ?>"></script>
<script src="<?php echo e(asset('js/owl.carousel.min.js')); ?>"></script>
<script src="<?php echo e(asset('js/jquery.stellar.min.js')); ?>"></script>
<script src="<?php echo e(asset('js/jquery.waypoints.min.js')); ?>"></script>
<script src="<?php echo e(asset('js/jquery.animateNumber.min.js')); ?>"></script>
<script src="<?php echo e(asset('js/aos.js')); ?>"></script>
<script src="<?php echo e(asset('js/app.js')); ?>"></script>

<script src="<?php echo e(asset('vendor/backpack/crud/js/crud.js')); ?>"></script>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/noty/lib/noty.css">
<script src="https://cdn.jsdelivr.net/npm/noty/lib/noty.min.js"></script>

<?php echo $__env->yieldContent("script"); ?>
<?php echo $__env->yieldPushContent('after_scripts'); ?>

<script>
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

window.deleteEntry = function(button) {

    var button = $(button);
    var route = button.attr('data-route');
    var row = button.closest('tr');

    swal({
        title: "Uyarı",
        text: "Silmek istediğinize emin misiniz?",
        icon: "warning",
        buttons: true,
    }).then((value) => {
        if (value) {
            $.ajax({
                url: route,
                type: 'DELETE',
                success: function(result) {
                    row.remove();

                    new Noty({
                        type: "success",
                        text: "Silindi"
                    }).show();
                },
                error: function(xhr) {
                    console.log(xhr); // BURAYA BAK
                    swal("Hata", "Silme işlemi başarısız", "error");
                }
            });
        }
    });
}
</script>

<!-- Scripts End -->
</body>
</html><?php /**PATH /Users/emre/kalite_new/kalite/tr/resources/views/layouts/app.blade.php ENDPATH**/ ?>