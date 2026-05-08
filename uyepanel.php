<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetim Paneli</title>
    <link rel="stylesheet" href="css/uyepanel.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <script>
        

        function fillForm(id, ad, soyad, eposta, kullaniciad, sifre) {
            document.getElementById("uye_id").value = id;
            document.getElementById("uye_ad").value = ad;
            document.getElementById("uye_soyad").value = soyad;
            document.getElementById("eposta").value = eposta;
            document.getElementById("kullaniciad").value = kullaniciad;
            document.getElementById("sifre").value = sifre;
        }
    </script>
</head>
<body>
    <div class="sidebar">
        <ul>
            <li><a href="adminpanel.php"><i class="fa-solid fa-user-tie"></i> Adminler</a></li>
            <li><a href="uyepanel.php" class="active"><i class="fa-solid fa-users"></i> Üyeler</a></li>
            <li><a href="haberpanel.php"><i class="fa-solid fa-newspaper"></i> Haberler</a></li>
            <li><a href="yorumpanel.php"><i class="fa-solid fa-comment"></i> Yorumlar</a></li>
            <li><a href="yazarpanel.php"><i class="fa-solid fa-pencil"></i></i> Yazarlar</a></li>
            <li><a href="kategoripanel.php"><i class="fa-solid fa-list"></i></i> Kategoriler</a></li>
        </ul>
    </div>

    <div class="topbar">
        <ul>
            <li><a href="anasayfa.php"><i class="fa-solid fa-house"></i> Web Sitesine Dön</a></li>
            <li><a href="panelgiris.php"><i class="fa-solid fa-door-open"></i> Çıkış</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="form-container">
            <form action="uyepanel.php" method="post">
                <input type="hidden" id="uye_id" name="uye_id">
                
                <label for="uye_ad">Üye Adı:</label>
                <input type="text" id="uye_ad" name="uye_ad" required>
                
                <label for="uye_soyad">Üye Soyadı:</label>
                <input type="text" id="uye_soyad" name="uye_soyad" required>

                <label for="eposta">Eposta:</label>
                <input type="email" id="eposta" name="eposta" required>

                <label for="kullaniciad">Kullanıcı Adı:</label>
                <input type="text" id="kullaniciad" name="kullaniciad" required>

                <label for="sifre">Şifre:</label>
                <input type="password" id="sifre" name="sifre" required>
                
                <div class="form-buttons">
                    <button type="submit" name="action" value="Kaydet">Kaydet</button>
                    <button type="reset">İptal</button>
                </div>
            </form>
        </div>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Üye Id</th>
                        <th>Üye Ad</th>
                        <th>Üye Soyad</th>
                        <th>Eposta</th>
                        <th>Kullanıcı Ad</th>
                        <th>Şifre</th>
                        <th>İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    

                        include("baglanti.php");

                        if (isset($_POST['action'])) {
                            $uye_id = $_POST["uye_id"];
                            $ad = $_POST["uye_ad"];
                            $soyad = $_POST["uye_soyad"];
                            $eposta = $_POST["eposta"];
                            $kullaniciad = $_POST["kullaniciad"];
                            $sifre = $_POST["sifre"];

                            if ($_POST['action'] == 'Kaydet') {
                                if ($uye_id) {
                                    // Güncelleme işlemi
                                    $guncelle = "UPDATE uyeler SET uye_ad = ?, uye_soyadi = ?, uye_eposta = ?, uye_kullaniciad = ?, uye_sifre = ? WHERE uye_id = ?";
                                    $stmt = $baglan->prepare($guncelle);
                                    $stmt->bind_param("sssssi", $ad, $soyad, $eposta, $kullaniciad, $sifre, $uye_id);
                                    if ($stmt->execute() === TRUE) {
                                        echo "<script>alert('Başarılı bir şekilde üye güncellendi.'); window.location.href='uyepanel.php';</script>";
                                    } else {
                                        echo "<script>alert('Güncelleme işlemi sırasında bir hata oluştu.');</script>";
                                    }
                                } else {
                                    // Ekleme işlemi
                                    $ekle = "INSERT INTO uyeler (uye_ad, uye_soyadi, uye_eposta, uye_kullaniciad, uye_sifre) VALUES (?, ?, ?, ?, ?)";
                                    $stmt = $baglan->prepare($ekle);
                                    $stmt->bind_param("sssss", $ad, $soyad, $eposta, $kullaniciad, $sifre);

                                    if ($stmt->execute() === TRUE) {
                                        echo "<script>alert('Başarılı bir şekilde üye kaydını yaptınız.'); window.location.href='uyepanel.php';</script>";
                                    } else {
                                        echo "<script>alert('Bütün alanları doldurduğunuza emin olun.');</script>";
                                    }
                                }
                            }
                        }

                        if (isset($_GET['sil'])) {
                            $uye_id = $_GET['sil'];
                            $sil = "DELETE FROM uyeler WHERE uye_id = ?";
                            $stmt = $baglan->prepare($sil);
                            $stmt->bind_param("i", $uye_id);
                            $stmt->execute();
                            if ($stmt->affected_rows > 0) {
                                echo "<script>alert('Kayıt başarıyla silindi.'); window.location.href='uyepanel.php';</script>";
                            } else {
                                echo "<script>alert('Kayıt silinirken bir hata oluştu.');</script>";
                            }
                        }

                        $sec = "SELECT * FROM uyeler";
                        $sonuc = $baglan->query($sec);

                        if ($sonuc->num_rows > 0) {
                            while ($cek = $sonuc->fetch_assoc()) {
                                echo "
                                <tr>
                                    <td>" . $cek['uye_id'] . "</td>
                                    <td>" . $cek['uye_ad'] . "</td>
                                    <td>" . $cek['uye_soyadi'] . "</td>
                                    <td>" . $cek['uye_eposta'] . "</td>
                                    <td>" . $cek['uye_kullaniciad'] . "</td>
                                    <td>" . $cek['uye_sifre'] . "</td>
                                    <td>
                                        <button onclick='fillForm(\"" . $cek['uye_id'] . "\", \"" . $cek['uye_ad'] . "\", \"" . $cek['uye_soyadi'] . "\", \"" . $cek['uye_eposta'] . "\", \"" . $cek['uye_kullaniciad'] . "\", \"" . $cek['uye_sifre'] . "\")'>Güncelle</button>
                                        <a href='uyepanel.php?sil=" . $cek['uye_id'] . "' onclick='return confirm(\"Bu kaydı silmek istediğinize emin misiniz?\")'>Sil</a>
                                    </td>
                                </tr>
                                ";
                            }
                        } else {
                            echo "<tr><td colspan='6'>Veritabanında kayıtlı hiçbir veri bulunamadı.</td></tr>";
                        }
                    
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
