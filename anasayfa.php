<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/anasayfa.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <title>HABER RADARI</title>
</head>
<body>

<header class="main-header fixed-header">
    <div class="navbar_tepe">
        <div class="slogan">
            <a href="#">Haber Radarı | "Haberin Merkezi: Doğru, Tarafsız, Hızlı!"</a>
        </div>
        <ul class="nav_sosyalmedya">
            <li><a href="https://x.com/"><small class="fab fa-twitter"></small></a></li>
            <li><a href="https://www.facebook.com/?locale=tr_TR"><small class="fab fa-facebook-f"></small></a></li>
            <li><a href="https://www.instagram.com/accounts/login/"><small class="fab fa-instagram"></small></a></li>
        </ul>
    </div>
</header>

<div class="header-space"></div>

<header class="section-header">
    <ul class="nav_logo">
        <li><a href="panelgiris.php"><h1>HABER</h1></a></li>
        <li><a href="panelgiris.php"><h1><span>RADARI</span></h1></a></li>
    </ul>
</header>

<header class="article-header">
    <ul class="nav_menu">
        <li><a href="anasayfa.php" class="active">Anasayfa</a></li>
        <li><a href="sondakika.php">Son Dakika</a></li>
        <li><a href="dunya.php">Dünya</a></li>
        <li><a href="spor.php">Spor</a></li>
        <li><a href="teknoloji.php">Teknoloji</a></li>
        <li><a href="uyegiris.php">Üye Giriş</a></li>
        <li><a href="uyekayit.php">Kayıt ol</a></li>
    </ul>
</header>

<!---------------------------------------------------------------------anasayfa--------------------vt den haber ekle-------------------------------------->

<section id="anasayfa" class="anasayfa">
    <div id="slider-wrapper-n">
        <div class="slider-n">
            <?php
                include("baglanti.php");
                $sorgu = "SELECT h.haber_id, h.haber_resimyolu, h.haber_tarih, k.kategori_ad, h.haber_baslik
                          FROM haberler h
                          JOIN kategoriler k ON h.kategori_id = k.kategori_id
                          WHERE k.kategori_ad = 'son dakika';";
                $sonuc = $baglan->query($sorgu);

                if ($sonuc->num_rows > 0) {
                    $index = 1;
                    while ($haber = $sonuc->fetch_assoc()) {
                        echo '<u class="img-' . $index . '">';
                        echo '<img src="img/' . htmlspecialchars($haber['haber_resimyolu']) . '">';
                        echo '<span><a href="#">' . htmlspecialchars($haber['kategori_ad']) . '</a></span>';
                        echo '<a href="sondakika.php#news_' . $haber['haber_id'] . '"><h2>' . htmlspecialchars($haber['haber_baslik']) . '</h2></a>';
                        echo '<a class="date" href="#">' . htmlspecialchars($haber['haber_tarih']) . '</a>';
                        echo '</u>';
                        $index++;
                    }
                } else {
                    echo "<p>Henüz 'son dakika' kategorisinde haber eklenmemiş.</p>";
                }
                $baglan->close();
            ?>
        </div>
    </div>

<!---------------------------------------------------------------------dünya-----------------------------vt den haber ekle----------------------------->

    <div class="grid-container">
        <?php
            include("baglanti.php");
            $sorgu = "SELECT h.haber_resimyolu, h.haber_tarih, k.kategori_ad, h.haber_baslik
                      FROM haberler h
                      JOIN kategoriler k ON h.kategori_id = k.kategori_id
                      WHERE k.kategori_ad = 'dünya';";
            $sonuc = $baglan->query($sorgu);

            if ($sonuc->num_rows > 0) {
                while ($haber = $sonuc->fetch_assoc()) {
                    echo '<div class="grid-item">';
                    echo '<img src="img/' . htmlspecialchars($haber['haber_resimyolu']) . '" alt="Haber Resmi">';
                    echo '<div class="overlay">';
                    echo '<span><a href="#">Kategori: ' . htmlspecialchars($haber['kategori_ad']) . '</a></span>';
                    echo '<a class="baslik-d" href="dunya.php"><h2>' . htmlspecialchars($haber['haber_baslik']) . '</h2></a>';
                    echo '<a class="date-d" href="#">' . htmlspecialchars($haber['haber_tarih']) . '</a>';
                    echo '</div>';
                    echo '</div>';
                }
            } else {
                echo "<p>Henüz 'dünya' kategorisinde haber eklenmemiş.</p>";
            }
            $baglan->close();
        ?>
    </div>
</section>

<!---------------------------------------------------------------------spor-----------------------------------vt den haber ekle----------------------------->

<section id="spor" class="spor">
    <div class="section_title_h2-s">
        <h2>SPOR</h2>
    </div>
    <div class="container">
        <?php
            include("baglanti.php");
            $sorgu = "SELECT 
    h.haber_resimyolu,
    h.haber_tarih,
    k.kategori_ad,
    h.haber_baslik,
    h.haber_ozet,
    y.yazar_adsoyad
FROM 
    haberler h
JOIN 
    kategoriler k ON h.kategori_id = k.kategori_id
JOIN 
    yazarlar y ON h.yazar_id = y.yazar_id
                      WHERE k.kategori_ad = 'spor';";
            $sonuc = $baglan->query($sorgu);

            if ($sonuc->num_rows > 0) {
                while ($haber = $sonuc->fetch_assoc()) {
                    echo '<div class="box">';
                    echo '<img src="img/' . htmlspecialchars($haber['haber_resimyolu']) . '" alt="Haber Resmi">';
                    echo '<p class="date">' . htmlspecialchars($haber['haber_tarih']) . '</p>';
                    echo '<a href="#"><p class="category">' . htmlspecialchars($haber['kategori_ad']) . '</p></a>';
                    echo '<h2 class="title"><a href="spor.php">' . htmlspecialchars($haber['haber_baslik']) . '</a></h2>';
                    echo '<p class="summary">' . htmlspecialchars($haber['haber_ozet']) . '</p>';
                    echo '<hr>';
                    echo '<div class="author">';
                    echo '<img src="img/user (4)1.png" alt="Yazar Iconu">';
                    echo '<a href="#"><p>' . htmlspecialchars($haber['yazar_adsoyad']) . '</p></a>';
                    echo '</div>';
                    echo '</div>';
                }
            } else {
                echo "<p>Henüz haber eklenmemiş.</p>";
            }
            $baglan->close();
        ?>
    </div>
</section>
<!---------------------------------------------------------------------teknoloji----------------------------vt den haber ekle------------------------------>
<section id="teknoloji" class="teknoloji">
    <div class="section_title_h2-t">
        <h2>TEKNOLOJİ</h2>
    </div>
    <div class="container">
        <?php
            include("baglanti.php");
            $sorgu = "SELECT 
    h.haber_resimyolu,
    h.haber_tarih,
    k.kategori_ad,
    h.haber_baslik,
    h.haber_ozet,
    y.yazar_adsoyad
FROM 
    haberler h
JOIN 
    kategoriler k ON h.kategori_id = k.kategori_id
JOIN 
    yazarlar y ON h.yazar_id = y.yazar_id
                      WHERE k.kategori_ad = 'teknoloji';";
            $sonuc = $baglan->query($sorgu);

            if ($sonuc->num_rows > 0) {
                while ($haber = $sonuc->fetch_assoc()) {
                    echo '<div class="box">';
                    echo '<img src="img/' . htmlspecialchars($haber['haber_resimyolu']) . '" alt="Haber Resmi">';
                    echo '<p class="date">' . htmlspecialchars($haber['haber_tarih']) . '</p>';
                    echo '<a href="#"><p class="category">' . htmlspecialchars($haber['kategori_ad']) . '</p></a>';
                    echo '<h2 class="title"><a href="teknoloji.php">' . htmlspecialchars($haber['haber_baslik']) . '</a></h2>';
                    echo '<p class="summary">' . htmlspecialchars($haber['haber_ozet']) . '</p>';
                    echo '<hr>';
                    echo '<div class="author">';
                    echo '<img src="img/user (4)1.png" alt="Yazar Iconu">';
                    echo '<a href="#"><p>' . htmlspecialchars($haber['yazar_adsoyad']) . '</p></a>';
                    echo '</div>';
                    echo '</div>';
                }
            } else {
                echo "<p>Henüz haber eklenmemiş.</p>";
            }
            $baglan->close();
        ?>
    </div>
</section>
<!-------------------------------------------------------------------------------------------------------------------------------------------------->
<footer id="iletisim" class="iletisim">
    <div class="footer-main">
        <div class="footer-left">
            <a href="#"><h3>İLETİŞİM</h3></a>
            <p><i class="fa fa-map-marker-alt"></i> 71 Sokak, Kırıkkale, TR</p>
            <p><i class="fa fa-phone-alt"></i> +012 345 67890</p>
            <p><i class="fa fa-envelope"></i> haberradari@outlook.com</p>
        </div>
    </div>
    <div class="footer-bottom">
        <p>©<a href="http://localhost/haber_sitesi/html/anasayfa.php#anasayfa">HABER RADARI</a> Tüm Haklar Saklıdır.</p>
    </div>
</footer>



</body>
</html>












