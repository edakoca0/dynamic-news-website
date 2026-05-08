<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetici Paneli</title>
    <link rel="stylesheet" href="css/yazarpanel.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <script>
       

        function fillForm(id, yazaradsoyad) {
            document.getElementById("yazar_id").value = id;
            document.getElementById("yazaradsoyad").value = yazaradsoyad;
            
        }
    </script>
</head>
<body>
    <div class="sidebar">
        <ul>
            <li><a href="adminpanel.php"><i class="fa-solid fa-user-tie"></i> Adminler</a></li>
            <li><a href="uyepanel.php"><i class="fa-solid fa-users"></i> Üyeler</a></li>
            <li><a href="haberpanel.php"><i class="fa-solid fa-newspaper"></i> Haberler</a></li>
            <li><a href="yorumpanel.php"><i class="fa-solid fa-comment"></i> Yorumlar</a></li>
            <li><a href="yazarpanel.php" class="active"><i class="fa-solid fa-pencil"></i></i> Yazarlar</a></li>
            <li><a href="kategoripanel.php"><i class="fa-solid fa-list"></i></i> Kategoriler</a></li>
        </ul>
    </div>

    <div class="topbar">
        <ul>
            <li><a href="anasayfa.php"><i class="fa-solid fa-house"></i> Web Sitesine Dön</a></li>
            <li><a href="panelgiris.php"><i class="fa-solid fa-door-open"></i> Çıkış</a></li>
        </ul>
    </div>

    <div class="content">
        <div class="form-container">
            <form action="yazarpanel.php" method="post">
                <input type="hidden" id="yazar_id" name="yazar_id">
                <label for="yazaradsoyad">Yazar Ad Soyad</label>
                <input type="text" id="yazaradsoyad" name="yazaradsoyad" required>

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
                        <th>ID</th>
                        <th>Yazar Ad Soyad</th>
                        <th>İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php

                        include("baglanti.php");

                        if (isset($_POST['action'])) {
                            $yazar_id = $_POST["yazar_id"];
                            $yazaradsoyad = $_POST["yazaradsoyad"];

                            if ($_POST['action'] == 'Kaydet') {
                                if ($yazar_id) {
                                    // Güncelleme işlemi
                                    $guncelle = "UPDATE yazarlar SET yazar_adsoyad = ? WHERE yazar_id = ?";
                                    $stmt = $baglan->prepare($guncelle);
                                    $stmt->bind_param("si", $yazaradsoyad, $yazar_id);
                                    if ($stmt->execute() === TRUE) {
                                        echo "<script>alert('Başarılı bir şekilde yazar güncellendi.'); window.location.href='yazarpanel.php';</script>";
                                    } else {
                                        echo "<script>alert('Güncelleme işlemi sırasında bir hata oluştu.');</script>";
                                    }
                                } else {
                                    // Ekleme işlemi
                                    $ekle = "INSERT INTO yazarlar (yazar_adsoyad) VALUES (?)";
                                    $stmt = $baglan->prepare($ekle);
                                    $stmt->bind_param("s", $yazaradsoyad);

                                    if ($stmt->execute() === TRUE) {
                                        echo "<script>alert('Başarılı bir şekilde yazar kaydını yaptınız.'); window.location.href='yazarpanel.php';</script>";
                                    } else {
                                        echo "<script>alert('Bütün alanları doldurduğunuza emin olun.');</script>";
                                    }
                                }
                            }
                        }

                        if (isset($_GET['sil'])) {
                            $yazar_id = $_GET['sil'];
                            $sil = "DELETE FROM yazarlar WHERE yazar_id = ?";
                            $stmt = $baglan->prepare($sil);
                            $stmt->bind_param("i", $yazar_id);
                            $stmt->execute();
                            if ($stmt->affected_rows > 0) {
                                echo "<script>alert('Yazar başarıyla silindi.'); window.location.href='yazarpanel.php';</script>";
                            } else {
                                echo "<script>alert('Kayıt silinirken bir hata oluştu.');</script>";
                            }
                        }

                        $sec = "SELECT * FROM yazarlar";
                        $sonuc = $baglan->query($sec);

                        if ($sonuc->num_rows > 0) {
                            while ($cek = $sonuc->fetch_assoc()) {
                                echo "
                                <tr>
                                    <td>" . $cek['yazar_id'] . "</td>
                                    <td>" . $cek['yazar_adsoyad'] . "</td>

                                    <td>
                                        <button onclick='fillForm(\"" . $cek['yazar_id'] . "\", \"" . $cek['yazar_adsoyad'] . "\")'>Güncelle</button>
                                        <a href='yazarpanel.php?sil=" . $cek['yazar_id'] . "' onclick='return confirm(\"Bu kaydı silmek istediğinize emin misiniz?\")'>Sil</a>
                                    </td>
                                </tr>
                                ";
                            }
                        } else {
                            echo "<tr><td colspan='4'>Veritabanında kayıtlı hiçbir veri bulunamadı.</td></tr>";
                        }
                    
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>