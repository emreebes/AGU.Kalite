@php
    $email = Config::get('settings.contact_email');
    $facebook = Config::get('settings.facebook');
    $twitter = Config::get('settings.twitter');
    $instagram = Config::get('settings.instagram');
    $youtube = Config::get('settings.youtube');
@endphp
<footer class="site-footer bg-base">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4 mb-md-0">
                <p>
                    <span class="icon-map"></span> Abdullah Gül Üniversitesi Rektörlüğü<br />
                    Sümer Kampüsü, 38080 Kayseri / TÜRKİYE
                </p>
            </div>
            <div class="col-md-5 mb-4 mb-md-0 ml-auto">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <ul class="list-unstyled">
                            <li><span class="icon-phone-square"></span> +90 352 224 88 00 (PBX)</li>
                            <li><span class="icon-fax"></span> +90 352 338 88 28 (FAX)</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <ul class="list-unstyled">
                            <li><span class="icon-headphones"></span> +90 850 360 02 48 (AGU)</li>
                            <li><span class="icon-whatsapp"></span> +90 549 241 93 80 (WhatsApp)</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="row">
                    <div class="col-md-12">
                        <p>
                            <a href="//www.facebook.com/{{ $facebook }}" target="_blank" class="pb-2 pr-2 pl-0"><span class="icon-facebook"></span></a>
                            <a href="//x.com/{{ $twitter }}" target="_blank" class="p-2"><span class="icon-twitter"></span></a>
                            <a href="//instagram.com/{{ $instagram }}" target="_blank" class="p-2"><span class="icon-instagram"></span></a>
                            <a href="//youtube.com/user/{{ $youtube }}" target="_blank" class="p-2"><span class="icon-youtube-play"></span></a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

<section class="copyright bg-black">
    <div class="container">
        <div class="row">
            <div class="col-md-12 ">
                <div class="text-center text-white">
                    Copyright &copy;<script>document.write(new Date().getFullYear());</script> Abdullah Gül Üniversitesi. Tüm hakları saklıdır.
                </div>
            </div>
        </div>
    </div>
</section>