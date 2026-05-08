<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<!-- icon -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <meta charset="utf-8">
    <title>Panel Girişi</title>
    

<style>
body {font-family: Arial, Helvetica, sans-serif;}
* {box-sizing: border-box;}

.input-container {
  display: -ms-flexbox; /* IE10 */
  display: flex;
  width: 100%;
  margin-bottom: 15px;
}

.icon {
  padding: 10px;
  background: dodgerblue;
  color: white;
  min-width: 50px;
  text-align: center;
}

.input-field {
  width: 100%;
  padding: 10px;
  outline: none;
}

.input-field:focus {
  border: 2px solid dodgerblue;
}

.btn-container{
  display: -ms-flexbox; /* IE10 */
  display: flex;
  width: 100%;
  margin-bottom: 15px;
  gap:180px;
}

/* Set a style for the submit button */
.btn {
  background-color: dodgerblue;
  color: white;
  padding: 15px 20px;
  border: none;
  cursor: pointer;
  width: 100%;
  opacity: 0.9;
}

.btn:hover {
  opacity: 1;
}
</style>
</head>
<body>
<!-------------------------------------------------------------------->
<form action="panelgiris.php" method="post" style="max-width:500px;margin:auto">  <!---ÖNEMLİ-->
  <h2>Panel Girişi</h2>
  <div class="input-container">
    <i class="fa fa-user icon"></i>
    <input class="input-field" type="text" placeholder="Kullanıcı Adı" name="usrnm">
  </div>
  
  <div class="input-container">
    <i class="fa fa-key icon"></i>
    <input class="input-field" type="password" placeholder="Şifre" name="psw">
  </div>
  <div class="btn-container">
  <button type="submit" class="btn">Giriş Yap</button>
  <button type="reset" class="btn">İptal</button>
  </div>
</form>

</body>
</html>

<!-------------------------------------------------------------------->


<?php
include("baglanti.php");  // Bağlantı kurdum

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kullaniciadi = $_POST['usrnm'];
    $sifre = $_POST['psw'];


    $sql = "SELECT * FROM adminler WHERE admin_ad = ? AND admin_sifre = ?";
    $stmt = $baglan->prepare($sql);
    $stmt->bind_param("ss", $kullaniciadi, $sifre);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['admin_ad'] = $kullaniciadi;
        echo "<script>alert('Giriş başarılı!')</script>";
        header("location:adminpanel.php");

    } else {
        echo "<script>alert('E-posta veya şifre hatalı!')</script>";
    }

    $stmt->close();
    $baglan->close();
}
?>



