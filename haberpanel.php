<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetim Paneli - Haberler</title>
    <link rel="stylesheet" href="css/haberpanel.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <script>
        
        
        function fillForm(haber_id, tarih, kategori, baslik, ozet, icerik, yazar, resimyolu) {
            document.getElementById("haber_id").value = haber_id;
            document.getElementById("tarih").value = tarih;
            document.getElementById("kategori").value = kategori;
            document.getElementById("baslik").value = baslik;
            document.getElementById("ozet").value = ozet;
            document.getElementById("icerik").value = icerik;
            document.getElementById("yazar").value = yazar;
            document.getElementById("resimyolu").value = resimyolu;
        }
    </script>
</head>
<body>
    <div class="sidebar">
        <ul>
            <li><a href="adminpanel.php"><i class="fa-solid fa-user-tie"></i> Adminler</a></li>
            <li><a href="uyepanel.php"><i class="fa-solid fa-users"></i> Üyeler</a></li>
            <li><a href="haberpanel.php" class="active"><i class="fa-solid fa-newspaper"></i> Haberler</a></li>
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
            <form action="haberpanel.php" method="post" enctype="multipart/form-data">
                <input type="hidden" id="haber_id" name="haber_id" value="">
                <input type="hidden" id="current_resimyolu" name="current_resimyolu" value="">
                
                <label for="tarih">Tarih:</label>
                <input type="date" id="tarih" name="tarih" required>
                
                <label for="kategori">Kategori:</label>
                <select id="kategori" name="kategori">
                    <?php
                    include("baglanti.php");
                    $kategori_sorgu = "SELECT * FROM kategoriler";
                    $kategori_sonuc = $baglan->query($kategori_sorgu);
                    
                    if ($kategori_sonuc->num_rows > 0) {
                        while($row = $kategori_sonuc->fetch_assoc()) {
                            echo '<option value="' . $row['kategori_id'] . '">' . $row['kategori_ad'] . '</option>';
                        }
                    }
                    ?>
                </select>
                
                <label for="baslik">Başlık:</label>
                <input type="text" id="baslik" name="baslik" required>
                
                <label for="ozet">Özet:</label>
                <textarea id="ozet" name="ozet" required></textarea>
                
                <label for="icerik">İçerik:</label>
                <textarea id="icerik" name="icerik" required></textarea>
                
                <label for="yazar">Yazar:</label>
                <select id="yazar" name="yazar">
                    <?php
                    $yazar_sorgu = "SELECT * FROM yazarlar";
                    $yazar_sonuc = $baglan->query($yazar_sorgu);
                    
                    if ($yazar_sonuc->num_rows > 0) {
                        while($row = $yazar_sonuc->fetch_assoc()) {
                            echo '<option value="' . $row['yazar_id'] . '">' . $row['yazar_adsoyad'] . '</option>';
                        }
                    }
                    ?>
                </select>
                
                <label for="resimyolu">Resim Yolu:</label>
                <input type="file" id="resimyolu" name="resimyolu">
                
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
                        <th>Haber ID</th>
                        <th>Haber Başlık</th>
                        <th>Haber Özet</th>
                        <th>Haber İçerik</th>
                        <th>Haber Tarih</th>
                        <th>Yazar Ad Soyad</th>
                        <th>Kategori Adı</th>
                        <th>Haber Resim Yolu</th>
                        <th>İşlem</th>
                        <th>İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        include("baglanti.php");

                        if (isset($_POST['action'])) {
                            $haber_id = $_POST["haber_id"];
                            $tarih = $_POST["tarih"];
                            $kategori = $_POST["kategori"];
                            $baslik = $_POST["baslik"];
                            $ozet = $_POST["ozet"];
                            $icerik = $_POST["icerik"];
                            $yazar = $_POST["yazar"];
                            $resimyolu = $_FILES["resimyolu"]["name"];
                            $resim_tmp = $_FILES["resimyolu"]["tmp_name"];
                            $resim_kaydet = move_uploaded_file($resim_tmp, "img/$resimyolu");
                        
                            if (!$resim_kaydet && !empty($resimyolu)) {
                                echo "<script>alert('Resim yüklenirken bir hata oluştu.');</script>";
                            }

                            if ($_POST['action'] == 'Kaydet') {
                                if ($haber_id) {
                                    // Güncelleme işlemi
                                    if(empty($resimyolu)){
                                        $resimyolu = $_POST["current_resimyolu"];
                                    }
                                    $guncelle = "UPDATE haberler SET haber_baslik = ?, haber_ozet = ?, haber_icerik = ?, haber_tarih = ?, yazar_id = ?, kategori_id = ?, haber_resimyolu = ? WHERE haber_id = ?";
                                    $stmt = $baglan->prepare($guncelle);
                                    $stmt->bind_param("ssssiisi", $baslik, $ozet, $icerik, $tarih, $yazar, $kategori, $resimyolu, $haber_id);
                                    if ($stmt->execute() === TRUE) {
                                        echo "<script>alert('Başarılı bir şekilde haber güncellendi.'); window.location.href='haberpanel.php';</script>";
                                    } else {
                                        echo "<script>alert('Güncelleme işlemi sırasında bir hata oluştu.');</script>";
                                    }
                                } else {
                                    // Ekleme işlemi
                                    $ekle = "INSERT INTO haberler (haber_baslik, haber_ozet, haber_icerik, haber_tarih, yazar_id, kategori_id, haber_resimyolu) VALUES (?, ?, ?, ?, ?, ?, ?)";
                                    $stmt = $baglan->prepare($ekle);
                                    $stmt->bind_param("ssssiis", $baslik, $ozet, $icerik, $tarih, $yazar, $kategori, $resimyolu);

                                    if ($stmt->execute() === TRUE) {
                                        echo "<script>alert('Başarılı bir şekilde haber kaydını yaptınız.'); window.location.href='haberpanel.php';</script>";
                                    } else {
                                        echo "<script>alert('Bütün alanları doldurduğunuza emin olun.');</script>";
                                    }
                                }
                            }
                        }
                        // Silme işlemi
                        if (isset($_GET['sil'])) {
                            $haber_id = $_GET['sil'];
                            $sil = "DELETE FROM haberler WHERE haber_id = ?";
                            $stmt = $baglan->prepare($sil);
                            $stmt->bind_param("i", $haber_id);
                            $stmt->execute();
                            if ($stmt->affected_rows > 0) {
                                echo "<script>alert('Haber başarıyla silindi.'); window.location.href='haberpanel.php';</script>";
                            } else {
                                echo "<script>alert('Haber silinirken bir hata oluştu.');</script>";
                            }
                        }

                        $sec = "SELECT * FROM haberler";
                        $sonuc = $baglan->query($sec);

                        if ($sonuc->num_rows > 0) {
                            while ($cek = $sonuc->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . $cek['haber_id'] . "</td>";
                                echo "<td>" . $cek['haber_baslik'] . "</td>";
                                echo "<td>" . $cek['haber_ozet'] . "</td>";
                                echo "<td>" . $cek['haber_icerik'] . "</td>";
                                echo "<td>" . $cek['haber_tarih'] . "</td>";
                                
                                // Yazar adını almak için yazar tablosundan sorgu
                                $yazar_id = $cek['yazar_id'];
                                $yazar_adi_sorgu = "SELECT yazar_adsoyad FROM yazarlar WHERE yazar_id = $yazar_id";
                                $yazar_adi_sonuc = $baglan->query($yazar_adi_sorgu);
                                if ($yazar_adi_sonuc->num_rows > 0) {
                                    $yazar = $yazar_adi_sonuc->fetch_assoc();
                                    echo '<td>' . $yazar['yazar_adsoyad'] . '</td>';
                                } else {
                                    echo '<td>Yazar bulunamadı</td>';
                                }
                                
                                // Kategori adını almak için kategori tablosundan sorgu
                                $kategori_id = $cek['kategori_id'];
                                $kategori_adi_sorgu = "SELECT kategori_ad FROM kategoriler WHERE kategori_id = $kategori_id";
                                $kategori_adi_sonuc = $baglan->query($kategori_adi_sorgu);
                                if ($kategori_adi_sonuc->num_rows > 0) {
                                    $kategori = $kategori_adi_sonuc->fetch_assoc();
                                    echo '<td>' . $kategori['kategori_ad'] . '</td>';
                                } else {
                                    echo '<td>Kategori bulunamadı</td>';
                                }
                                
                                echo "<td>" . $cek['haber_resimyolu'] . "</td>";
                                echo "<td>
                                        
                                         <button onclick='fillForm(\"" . $cek['haber_id'] . "\", \"" . $cek['haber_tarih'] . "\", \"" . $cek['kategori_id'] . "\", \"" . $cek['haber_baslik'] . "\", \"" . $cek['haber_ozet'] . "\", \"" . $cek['haber_icerik'] . "\", \"" . $cek['yazar_id'] . "\", \"" . $cek['haber_resimyolu'] . "\")'>Güncelle</button>
                                    </td>";
                                    echo "<td>
                                       
                                        <a href='haberpanel.php?sil=" . $cek['haber_id'] . "' onclick='return confirm(\"Bu kaydı silmek istediğinize emin misiniz?\")'>Sil</a>
                                    </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='10'>Veritabanında kayıtlı hiçbir veri bulunamadı.</td></tr>";
                        }
                    
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>