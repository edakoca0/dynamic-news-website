<?php
include("baglanti.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $haber_id = $_POST['haber_id'];
    $kullaniciadi = $_POST['uye_kullaniciad'];
    $message = $_POST['message'];

    $stmt = $baglan->prepare("SELECT uye_id FROM uyeler WHERE uye_kullaniciad = ?");
    $stmt->bind_param("s", $kullaniciadi);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $uye_id = $row['uye_id'];

        $stmt = $baglan->prepare("INSERT INTO yorumlar (yorum_tarih, yorum_icerik, uye_id, haber_id) VALUES (NOW(), ?, ?, ?)");
        $stmt->bind_param("sii", $message, $uye_id, $haber_id);

        if ($stmt->execute()) {
            header("Location: sondakika.php#comments_" . $haber_id); 
            exit();
        } else {
            echo "Yorum kaydedilirken bir hata oluştu.";
        }
    } else {
        echo "<script>window.location.href = 'uyekayit.php';</script>"; 
    }
    $stmt->close();
    $baglan->close();
}

// 'Son Dakika' kategorisindeki haberleri çek
$sql = "SELECT h.haber_id, h.haber_resimyolu, h.haber_tarih, k.kategori_ad, h.haber_baslik, h.haber_ozet, h.haber_icerik  
        FROM haberler h
        JOIN kategoriler k ON h.kategori_id = k.kategori_id
        WHERE k.kategori_ad = 'Son Dakika'";
$result = $baglan->query($sql);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/sondakika.css">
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

<div style="margin-top: 19px;">
    <header class="section-header">
        <ul class="nav_logo">
            <li><a href="panelgiris.php"><h1>HABER</h1></a></li>
            <li><a href="panelgiris.php"><h1><span>RADARI</span></h1></a></li>
        </ul>
    </header>
</div>

<div style="margin-top: 19px;">
    <header class="article-header">
        <ul class="nav_menu">
            <li><a href="anasayfa.php">Anasayfa</a></li>
            <li><a href="sondakika.php" class="active">Son Dakika</a></li>
            <li><a href="dunya.php">Dünya</a></li>
            <li><a href="spor.php">Spor</a></li>
            <li><a href="teknoloji.php">Teknoloji</a></li>
            <li><a href="uyegiris.php">Üye Giriş</a></li>
            <li><a href="uyekayit.php">Kayıt ol</a></li>
        </ul>
    </header>             
</div>

<div class="main-container">
    <?php
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $haber_id = $row['haber_id'];
            echo '<div class="news-container" id="news_' . $haber_id . '">';
            echo '<div class="news-box">';
            echo '<img src="img/' . htmlspecialchars($row['haber_resimyolu']) . '" alt="Haber Resmi" class="news-image">';
            echo '<a href="#"><p class="news-category">' . htmlspecialchars($row['kategori_ad']) . '</p></a>';
            echo '<p class="news-date">' . htmlspecialchars($row['haber_tarih']) . '</p>';
            echo '<h1 class="news-title">' . htmlspecialchars($row['haber_baslik']) . '</h1>';
            echo '<div class="news-summary">' . htmlspecialchars($row['haber_ozet']) . '</div>';
            echo '<div class="news-content">' . htmlspecialchars($row['haber_icerik']) . '</div>';
            echo '<hr>';
            echo '<div class="author">';
            echo '<img src="img/user (4)1.png" alt="Yazar Resmi" class="author-image">';
            echo '<a href="#"><p>YAZAR</p></a>';
            echo '</div>';
            echo '</div>';

            // yorumlar
            $comment_sql = "SELECT yorumlar.yorum_id, yorumlar.yorum_tarih, yorumlar.yorum_icerik, yorumlar.yorum_yanit, uyeler.uye_kullaniciad
                            FROM yorumlar
                            JOIN uyeler ON yorumlar.uye_id = uyeler.uye_id
                            WHERE yorumlar.haber_id = ? AND yorumlar.yorum_onay = 1";
            
            $stmt = $baglan->prepare($comment_sql);
            $stmt->bind_param("i", $haber_id);
            $stmt->execute();
            $comment_result = $stmt->get_result();

            echo '<div class="comments-box" id="comments_' . $haber_id . '">';
            echo '<h2>Yorumlar</h2>';
            echo '<div class="comments-area">';
            if ($comment_result->num_rows > 0) {
                while($comment_row = $comment_result->fetch_assoc()) {
                    echo '<div class="comment">';
                    echo '<p><strong>Kullanıcı Adı:</strong> ' . htmlspecialchars($comment_row['uye_kullaniciad']) . '</p>';
                    echo '<p><strong>Tarih:</strong> ' . htmlspecialchars($comment_row['yorum_tarih']) . '</p>';
                    echo '<p><strong>Yorum:</strong> ' . htmlspecialchars($comment_row['yorum_icerik']) . '</p>';
                    echo '<p><strong>Yanıt:</strong> ' . htmlspecialchars($comment_row['yorum_yanit']) . '</p>';
                    echo '<br>';
                    echo '</div>';
                }
            } else {
                echo '<p>Henüz yorum yapılmamış.</p>';
            }
            echo '</div>';
            echo '</div>';
            
            // yorum yap, her haber için yeniden oluşacak
            echo '<div class="comment-form-box">';
            echo '<h2>Yorum Yap</h2>';
            echo '<form action="sondakika.php" method="post" class="comment-form">';
            echo '<input type="hidden" name="haber_id" value="' . $haber_id . '">';
            echo '<div class="form-row">';
            echo '<div class="form-group">';
            echo '<label for="uye_kullaniciad_' . $haber_id . '">Kullanıcı Adı:</label>';
            echo '<input type="text" id="uye_kullaniciad_' . $haber_id . '" name="uye_kullaniciad" required>';
            echo '</div>';
            echo '</div>';
            echo '<label for="message_' . $haber_id . '">Mesaj:</label>';
            echo '<textarea id="message_' . $haber_id . '" name="message" rows="4" required></textarea>';
            echo '<button type="submit">Gönder</button>';
            echo '</form>';
            echo '</div>';
            echo '</div>'; // haber container bitti
        }
    } else {
        echo '<p>Hiç haber bulunamadı.</p>';
    }
    ?>
</div>

<footer id="ıletısım" class="ıletısım">
    <div class="footer-main">
        <div class="footer-left">
            <a href=""><h3>İLETİŞİM</h3></a>
            <p><i class="fa fa-map-marker-alt"></i> 71 Sokak, Kırıkkale, TR</p>
            <p><i class="fa fa-phone-alt"></i> +012 345 67890</p>
            <p><i class="fa fa-envelope"></i> haberradari@outlook.com</p>
        </div>
    </div>
    <div class="footer-bottom">
        <p>©<a href="http://localhost/haber_sitesi/html/sondakika.php">HABER RADARI</a> Tüm Haklar Saklıdır.</p>
    </div>
</footer>

</body>
</html>


