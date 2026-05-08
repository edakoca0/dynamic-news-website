<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetici Paneli</title>
    <link rel="stylesheet" href="css/kategoripanel.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <script>
        //güncelle butonuna basınca textboxlara doldur
        function fillForm(id, kategoriad) {
            document.getElementById("kategori_id").value = id;
            document.getElementById("kategoriad").value = kategoriad;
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
            <li><a href="yazarpanel.php"><i class="fa-solid fa-pencil"></i></i> Yazarlar</a></li>
            <li><a href="kategoripanel.php" class="active"><i class="fa-solid fa-list"></i></i> Kategoriler</a></li>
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
            <form action="kategoripanel.php" method="post">
                <input type="hidden" id="kategori_id" name="kategori_id">
                <label for="kategoriad">Kategori Adı</label>
                <input type="text" id="kategoriad" name="kategoriad" required>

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
                        <th>Kategori Adı</th>
                        <th>İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    
                        include("baglanti.php");

                        if (isset($_POST['action'])) {
                            $kategori_id = $_POST["kategori_id"];
                            $kategoriad = $_POST["kategoriad"];

                            if ($_POST['action'] == 'Kaydet') {
                                if ($kategori_id) {
                                    // Güncelleme işlemi
                                    $guncelle = "UPDATE kategoriler SET kategori_ad = ? WHERE kategori_id = ?";
                                    $stmt = $baglan->prepare($guncelle);
                                    $stmt->bind_param("si", $kategoriad, $kategori_id);
                                    if ($stmt->execute() === TRUE) {
                                        echo "<script>alert('Başarılı bir şekilde kategori güncellendi.'); window.location.href='kategoripanel.php';</script>";
                                    } else {
                                        echo "<script>alert('Güncelleme işlemi sırasında bir hata oluştu.');</script>";
                                    }
                                } else {
                                    // Ekleme işlemi
                                    $ekle = "INSERT INTO kategoriler (kategori_ad) VALUES (?)";
                                    $stmt = $baglan->prepare($ekle);
                                    $stmt->bind_param("s", $kategoriad);

                                    if ($stmt->execute() === TRUE) {
                                        echo "<script>alert('Başarılı bir şekilde kategori kaydını yaptınız.'); window.location.href='kategoripanel.php';</script>";
                                    } else {
                                        echo "<script>alert('Bütün alanları doldurduğunuza emin olun.');</script>";
                                    }
                                }
                            }
                        }
                        
                        // Silme işlemi
                        if (isset($_GET['sil'])) {
                            $kategori_id = $_GET['sil'];
                            $sil = "DELETE FROM kategoriler WHERE kategori_id = ?";
                            $stmt = $baglan->prepare($sil);
                            $stmt->bind_param("i", $kategori_id);
                            $stmt->execute();
                            if ($stmt->affected_rows > 0) {
                                echo "<script>alert('Kategori başarıyla silindi.'); window.location.href='kategoripanel.php';</script>";
                            } else {
                                echo "<script>alert('Kayıt silinirken bir hata oluştu.');</script>";
                            }
                        }
                        
                        // Alanlara doldur işlemi
                        $sec = "SELECT * FROM kategoriler";
                        $sonuc = $baglan->query($sec);

                        if ($sonuc->num_rows > 0) {
                            while ($cek = $sonuc->fetch_assoc()) {
                                echo "
                                <tr>
                                    <td>" . $cek['kategori_id'] . "</td>
                                    <td>" . $cek['kategori_ad'] . "</td>
                                    <td>
                                        <button onclick='fillForm(\"" . $cek['kategori_id'] . "\", \"" . $cek['kategori_ad'] . "\")'>Güncelle</button>
                                        <a href='kategoripanel.php?sil=" . $cek['kategori_id'] . "' onclick='return confirm(\"Bu kaydı silmek istediğinize emin misiniz?\")'>Sil</a>
                                    </td>
                                </tr>
                                ";
                            }
                        } else {
                            echo "<tr><td colspan='3'>Veritabanında kayıtlı hiçbir veri bulunamadı.</td></tr>";
                        }
                    
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>

