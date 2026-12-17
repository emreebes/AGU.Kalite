<?php
    $email = Config::get('settings.contact_email');
    $facebook = Config::get('settings.facebook');
    $twitter = Config::get('settings.twitter');
    $instagram = Config::get('settings.instagram');
    $youtube = Config::get('settings.youtube');
?>
<head>
    <!-- FontAwesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

</head>
<footer class="site-footer bg-base">
    <div class="container">
        <div class="row">
            <div class="col-md-3 mb-4 mb-md-0">
                <h4 style="color: aliceblue;">Üniversite Hakkında</h4>
                <a href="https://akademi-tr.agu.edu.tr/">AGÜ Akademi</a><br />
                <a href="https://research.agu.edu.tr/ague-de-arastirma">AGÜ'de Araştırma</a><br />
                <a href="https://aday.agu.edu.tr/">Aday Öğrenci</a><br />
                <a href="http://www.agu.edu.tr/kampusler">Kampüsler</a><br />
                <a href="http://agu.edu.tr/userfiles/up/PDF/ogrencielkitapcigi2021.pdf">Öğrenci El Kitapçığı</a><br />
                <a href="https://aday.agu.edu.tr/#gelisimdestegi">Burslar ve Olanaklar</a><br />
                <a href="https://www.youtube.com/channel/UCqokHApAfpxT_atE9mrBYwA">AGÜ TV</a><br />
            </div>
            <div class="col-md-4 mb-4 ml-auto ">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h4 style="color: aliceblue;">Hızlı Erişim</h4>
                        <a href="https://kalite.agu.edu.tr/kalite-ekibimiz">Ekibimiz</a><br />
                        <a href="https://kalite.agu.edu.tr/bultenler">Bültenlerimiz</a><br />
                        <a href="https://kalite.agu.edu.tr/Kalite%20El%20Kitab%C4%B1">Kalite El Kitabı</a><br />
                        <a href="https://kalite.agu.edu.tr/Sertifikalar">Sertifikalarımız</a><br />
                        <a href="http://www.agu.edu.tr/akreditasyonlarimiz">Akreditasyonlarımız</a><br />
                        <a href="https://kalite.agu.edu.tr/Komisyonlar">Komisyonlar</a><br />
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4 mb-md-0">
                <div class="row">
                    <div class="col-md-12">
                        <h4 style="margin:0;--fontSize:21.6;--minFontSize:21.6;line-height:1.5; color: aliceblue;">İletişim</h4>
                        <a>  <a href="https://maps.app.goo.gl/3Siyx8yAvMDuBgWf7"><span class="icon-map"></span></a>  Abdullah Gül Üniversitesi Rektörlüğü
                            Sümer Kampüsü, 38080 Kayseri / TÜRKİYE
                        </a><br />
                        E-posta: <a href="mailto:kalite@agu.edu.tr">kalite@agu.edu.tr</a><br />
                        <span class="icon-headphones"></span> +90 850 360 02 48 (AGU)<br />
                        Dahili:<a>7439</a><br />
                        <p>
                            <a href="//www.facebook.com/<?php echo e($facebook); ?>" target="_blank" class="pb-2 pr-2 pl-0"><span class="icon-facebook"></span></a>
                            <a href="//x.com/<?php echo e($twitter); ?>" target="_blank" class="p-2"><span class="icon-twitter"></span></a>
                            <a href="//instagram.com/<?php echo e($instagram); ?>" target="_blank" class="p-2"><span class="icon-instagram"></span></a>
                            <a href="//youtube.com/user/<?php echo e($youtube); ?>" target="_blank" class="p-2"><span class="icon-youtube-play"></span></a>
                        </p>
                    </div>
                    <!-- Yukarı Çık Butonu -->
                    <a href="#" class="scroll-to-top" id="scrollToTopBtn">
                        <i class="fa fa-arrow-up"></i>
                    </a>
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


<script>
    // Sayfa kaydırıldıkça butonu gösterip gizle
    window.onscroll = function() {
        var scrollToTopBtn = document.getElementById("scrollToTopBtn");

        // Eğer sayfa 100px kadar kayarsa butonu göster
        if (document.body.scrollTop > 100 || document.documentElement.scrollTop > 100) {
            scrollToTopBtn.style.display = "block"; // Butonu göster
        } else {
            scrollToTopBtn.style.display = "none"; // Butonu gizle
        }
    };

    // Butona tıklama olayını ekle
    document.getElementById("scrollToTopBtn").addEventListener("click", function(event) {
        event.preventDefault();
        window.scrollTo({
            top: 0,
            behavior: "smooth" // Sayfayı yavaşça başa kaydır
        });
    });

</script><?php /**PATH /Users/emre/kalite_new/kalite/tr/resources/views/includes/footer.blade.php ENDPATH**/ ?>