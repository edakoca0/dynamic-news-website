<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetim Paneli</title>
    <link rel="stylesheet" href="css/yorumpanel.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        .reply-form {
            display: none;
            margin-top: 10px;
        }
        .reply-form textarea {
            display: block;
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <ul>
            <li><a href="adminpanel.php"><i class="fa-solid fa-user-tie"></i> Adminler</a></li>
            <li><a href="uyepanel.php"><i class="fa-solid fa-users"></i> Üyeler</a></li>
            <li><a href="haberpanel.php"><i class="fa-solid fa-newspaper"></i> Haberler</a></li>
            <li><a href="yorumpanel.php" class="active"><i class="fa-solid fa-comment"></i> Yorumlar</a></li>
            <li><a href="yazarpanel.php"><i class="fa-solid fa-pencil"></i> Yazarlar</a></li>
            <li><a href="kategoripanel.php"><i class="fa-solid fa-list"></i> Kategoriler</a></li>
        </ul>
    </div>

    <div class="topbar">
        <ul>
            <li><a href="anasayfa.php"><i class="fa-solid fa-house"></i> Web Sitesine Dön</a></li>
            <li><a href="panelgiris.php"><i class="fa-solid fa-door-open"></i> Çıkış</a></li>
        </ul>
    </div>
   
    <div class="main-content">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Yorum ID</th>
                        <th>Yorum Tarih</th>
                        <th>Yorum İçerik</th>
                        <th>Üye Kullanıcı Adı</th>
                        <th>Haber Başlığı</th>
                        <th>Yorum Yanıt</th>
                        <th>İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    include("baglanti.php");

                    // Silme işlemi
                    if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
                        $yorum_id = intval($_GET['id']);
                        $stmt = $baglan->prepare("DELETE FROM yorumlar WHERE yorum_id = ?");
                        $stmt->bind_param("i", $yorum_id);
                        $stmt->execute();
                        $stmt->close();
                        header("Location: yorumpanel.php");
                        exit();
                    }

                    // Onay işlemi
                    if (isset($_GET['action']) && $_GET['action'] === 'approve' && isset($_GET['id'])) {
                        $yorum_id = intval($_GET['id']);
                        $stmt = $baglan->prepare("UPDATE yorumlar SET yorum_onay = 1 WHERE yorum_id = ?");
                        $stmt->bind_param("i", $yorum_id);
                        $stmt->execute();
                        $stmt->close();
                        header("Location: yorumpanel.php");
                        exit();
                    }

                    // Yanıt ekleme işlemi
                    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['yorum_id']) && isset($_POST['yorum_yanit'])) {
                        $yorum_id = intval($_POST['yorum_id']);
                        $yorum_yanit = htmlspecialchars($_POST['yorum_yanit']);

                        $stmt = $baglan->prepare("UPDATE yorumlar SET yorum_yanit = ? WHERE yorum_id = ?");
                        $stmt->bind_param("si", $yorum_yanit, $yorum_id);
                        $stmt->execute();
                        $stmt->close();
                        header("Location: yorumpanel.php");
                        exit();
                    }

                    // Yorumları getir
                    $sec = "SELECT y.yorum_id, y.yorum_tarih, y.yorum_icerik, y.yorum_yanit, u.uye_kullaniciad, h.haber_baslik, y.yorum_onay 
                            FROM yorumlar y
                            JOIN uyeler u ON y.uye_id = u.uye_id
                            JOIN haberler h ON y.haber_id = h.haber_id";
                    $sonuc = $baglan->query($sec);
                    
                    if ($sonuc->num_rows > 0) {
                        while($cek = $sonuc->fetch_assoc()) {
                            echo '<tr>';
                            echo '<td>' . htmlspecialchars($cek['yorum_id']) . '</td>';
                            echo '<td>' . htmlspecialchars($cek['yorum_tarih']) . '</td>';
                            echo '<td>' . htmlspecialchars($cek['yorum_icerik']) . '</td>';
                            echo '<td>' . htmlspecialchars($cek['uye_kullaniciad']) . '</td>';
                            echo '<td>' . htmlspecialchars($cek['haber_baslik']) . '</td>';
                            echo '<td>' . htmlspecialchars($cek['yorum_yanit']) . '</td>';
                            echo '<td>';
                            echo '<a href="?action=delete&id=' . htmlspecialchars($cek['yorum_id']) . '" onclick="return confirm(\'Bu yorumu silmek istediğinizden emin misiniz?\');">Sil</a> | ';
                            if ($cek['yorum_onay'] == 0) {
                                echo '<a href="?action=approve&id=' . htmlspecialchars($cek['yorum_id']) . '">Onayla</a> | ';
                            }
                            echo '<a href="#yanit-form-' . htmlspecialchars($cek['yorum_id']) . '" onclick="document.getElementById(\'yanit-form-' . htmlspecialchars($cek['yorum_id']) . '\').style.display=\'block\';">Yanıtla</a>';
                            echo '</td>';
                            echo '</tr>';
                            // Yanıt formu
                            echo '<tr id="yanit-form-' . htmlspecialchars($cek['yorum_id']) . '" class="reply-form">
                                    <td colspan="7">
                                        <form action="" method="POST">
                                            <input type="hidden" name="yorum_id" value="' . htmlspecialchars($cek['yorum_id']) . '">
                                            <label for="yorum_yanit">Yanıt:</label>
                                            <textarea id="yorum_yanit" name="yorum_yanit" rows="3" required></textarea>
                                            <button type="submit">Gönder</button>
                                        </form>
                                    </td>
                                </tr>';
                        }
                    } else {
                        echo '<tr><td colspan="7">Hiç yorum bulunamadı.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>









