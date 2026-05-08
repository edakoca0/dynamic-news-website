<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetici Paneli</title>
    <link rel="stylesheet" href="css/adminpanel.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <script>
        function fillForm(id, username, password) {
            document.getElementById("admin_id").value = id;
            document.getElementById("username").value = username;
            document.getElementById("password").value = password;
        }
    </script>
</head>
<body>
    <div class="sidebar">
        <ul>
            <li><a href="adminpanel.php" class="active"><i class="fa-solid fa-user-tie"></i> Adminler</a></li>
            <li><a href="uyepanel.php"><i class="fa-solid fa-users"></i> Üyeler</a></li>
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

    <div class="content">
        <div class="form-container">
            <form action="adminpanel.php" method="post">
                <input type="hidden" id="admin_id" name="admin_id">
                <label for="username">Kullanıcı Adı</label>
                <input type="text" id="username" name="username" required>

                <label for="password">Şifre</label>
                <input type="password" id="password" name="password" required>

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
                        <th>Kullanıcı Adı</th>
                        <th>Şifre</th>
                        <th>İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        //veritabanı bağlantısı kurdum
                        include("baglanti.php");

                        if (isset($_POST['action'])) {
                            $admin_id = $_POST["admin_id"];
                            $ad = $_POST["username"];
                            $sifre = $_POST["password"];

                            if ($_POST['action'] == 'Kaydet') {
                                if ($admin_id) {
                                    // Güncelleme işlemi
                                    $guncelle = "UPDATE adminler SET admin_ad = ?, admin_sifre = ? WHERE admin_id = ?";
                                    $stmt = $baglan->prepare($guncelle);
                                    $stmt->bind_param("ssi", $ad, $sifre, $admin_id);
                                    if ($stmt->execute() === TRUE) {
                                        echo "<script>alert('Başarılı bir şekilde admin güncellendi.'); window.location.href='adminpanel.php';</script>";
                                    } else {
                                        echo "<script>alert('Güncelleme işlemi sırasında bir hata oluştu.');</script>";
                                    }
                                } else {
                                    // Ekleme işlemi
                                    $ekle = "INSERT INTO adminler (admin_ad, admin_sifre) VALUES (?, ?)";
                                    $stmt = $baglan->prepare($ekle);
                                    $stmt->bind_param("ss", $ad, $sifre);

                                    if ($stmt->execute() === TRUE) {
                                        echo "<script>alert('Başarılı bir şekilde admin kaydını yaptınız.'); window.location.href='adminpanel.php';</script>";
                                    } else {
                                        echo "<script>alert('Bütün alanları doldurduğunuza emin olun.');</script>";
                                    }
                                }
                            }
                        }

                        if (isset($_GET['sil'])) {
                            $admin_id = $_GET['sil'];
                            $sil = "DELETE FROM adminler WHERE admin_id = ?";
                            $stmt = $baglan->prepare($sil);
                            $stmt->bind_param("i", $admin_id);
                            $stmt->execute();
                            if ($stmt->affected_rows > 0) {
                                echo "<script>alert('Kayıt başarıyla silindi.'); window.location.href='adminpanel.php';</script>";
                            } else {
                                echo "<script>alert('Kayıt silinirken bir hata oluştu.');</script>";
                            }
                        }

                        $sec = "SELECT * FROM adminler";
                        $sonuc = $baglan->query($sec);

                        if ($sonuc->num_rows > 0) {
                            while ($cek = $sonuc->fetch_assoc()) {
                                echo "
                                <tr>
                                    <td>" . $cek['admin_id'] . "</td>
                                    <td>" . $cek['admin_ad'] . "</td>
                                    <td>" . $cek['admin_sifre'] . "</td>
                                    <td>
                                        <button onclick='fillForm(\"" . $cek['admin_id'] . "\", \"" . $cek['admin_ad'] . "\", \"" . $cek['admin_sifre'] . "\")'>Güncelle</button>
                                        <a href='adminpanel.php?sil=" . $cek['admin_id'] . "' onclick='return confirm(\"Bu kaydı silmek istediğinize emin misiniz?\")'>Sil</a>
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





