<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    
    <title>HABER RADARI</title>

<!-----------------------------------------------------------CSS----------------------------------------------------->
<style>
    html{   
    scroll-behavior: smooth;
  }
  
  *{
    padding: 0;
    margin: 0;
    box-sizing: border-box;
    list-style: none;
    text-decoration: none;
  }
  
  body{
    font-family: "Montserrat", sans-serif;
  }
  
  img{
    width: 100%;
  }
  
  section{
    padding: 100px 0;
    background: #ffffff;
  }
  
  .section_title_h2{
      margin-bottom: 15px;
      padding: 15px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      background: #1b1b1b;
      border: 1px solid #dee2e6;
      border-left: 5px solid #FFCC00;
      margin: -160px 150px;
  }
  
  .section_title_h2 h2{
    position: relative;
    text-align: center;
    color: #ffffff;
    font-size: 20px;
    transition: all .5s ease-in-out;
  }
  
  .section_title_h2 h2:hover{
    background-color: #1b1b1b;
    color: #ffae00;
  }
  
  /* ------------------------HEADER----------------------- */
  
  header{
    /***************background: #e1ff00;**************(bu renge gerek kalmadı tek olsaydı kullanırdım)***********/
    border-bottom: 1px solid rgba(255, 255, 255, 0.801);
    position: fixed;
    width: 100%;
    z-index: 5;
  }
  
  .navbar_tepe{
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 0 auto;
    width: 98%;
    padding: 10px 0;
  }
  
  .slogan a{
    color: #ffffff;
    /*---------------text-transform: uppercase;-------------(yazıların hepsini büyütme kodu)--------------*/
    font-size: small; 
  
  }
  
  .nav_sosyalmedya{
    display: flex;
  }
  
  .nav_sosyalmedya li a{
    margin-left: 15px;
    color: #ffffff;
    padding: 5px 15px;
    border-radius: 5px;
    transition: all .5s ease-in-out;
  }
  
  .nav_sosyalmedya li a:hover{
    background-color: #ffae00;
    color: #000000;
  }
  
  /*************************************************/
  
  
  /* Ana header stili */
  .main-header {
    background-color: #1b1b1b;
    color: white;
    padding: 1px;
    text-align: center;
  }
  
  /* Bölüm header stili */
  .section-header {
    background-color: #ffffff;
    color: rgb(0, 0, 0);
    padding: 15px;
    text-align: center;
    margin-top: 7px; /* Bölüm headerları arasında boşluk */
  }
  
  /* Makale header stili */
  .article-header {
    background-color: #1b1b1b;
    color: white;
    padding: 10px;
    text-align: center;
    margin-top: 99px; /* Makale headerları arasında boşluk */ 
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  
  /* Konumlandırma örneği */
  .fixed-header {
    position: fixed;
    top: 0;
    width: 100%;
    z-index: 1000; /* Diğer içeriklerin üstünde görünmesini sağlar */
  }
  
  /**********************************************************************************************/
  
  .nav_logo{
    display: flex;
    margin: 10 auto;
    width: 80%;
    padding: 8px 0;
  }
  
  .nav_logo li h1{
    color: #ffae00;
    text-transform: uppercase;
    margin-left: 1px;
    padding: 1px 1px;
    border-radius: 0px;
    transition: all .5s ease-in-out;
    font-size: 50px;
  }
  
  .nav_logo li h1 span{
    color: #000000;
    text-transform: uppercase;
    margin-left: 1px;
    padding: 1px 1px;
    border-radius: 0px;
    transition: all .5s ease-in-out;
  }
  
  
  .nav_logo li h1:hover{
    /****************background: #606060;********************(şeffaf olmayan renk)******************************/
    background-color: rgba(255, 255, 255, 0.5);
    color: #cd0000;
  }
  
  /****************************************************************************************************************************/
  
  .nav_menu{
    display: flex;
    justify-content: flex-start;
    align-items: flex-start;
    margin: 0 0;
    width: 80%;
    padding: 8px 0;
    
  }
  
  .nav_menu li a{
    margin-left: 15px;
    color: #ffffff;
    padding: 5px 15px;
    border-radius: 5px;
    transition: all .5s ease-in-out;
  }
  
  .nav_menu li .active{
    margin-left: 15px;
    padding: 5px 15px;
    border-radius: 5px;
    transition: all .5s ease-in-out;
    color: #212529;
    background-color: #ffae00;
    /*border-color: #bf9900;*/
  }
  
  .nav_menu li a:hover{
    background: #ffb300;
    color: #000000;
  }
  

/********************************************************form-üye********************************************************/

  .container-d {
    display: flex;
    margin-left: 98px;
    padding: 200px;
    margin-top: -390px;
    gap: 15px;
  }
  
  .container-d .box{
    width: 30%;
    background-color: #fff;
    left: -145px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    border-radius: 1opx;
    align-items: center;
    position: relative;
    overflow: hidden;
  }
  
  /****************************************kayıt*****************************************/
  
  .form-container {
    display: flex;
    gap: 50px;
    position: absolute;
    margin-top: 80px;
    margin-left: 480px;
  }
  
  .form-box-g {
    background-color: #ffffff;
    padding: 20px;
    border: 1px solid #ccc;
    border-radius: 5px;
    width: 500px;
  }
  
  .form-box-k {
    background-color: #ffffff;
    padding: 20px;
    border: 1px solid #ccc;
    border-radius: 5px;
    width: 600px;
  }
  
  .form-title {
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 1px solid #ccc;
    text-align: center;
  }
  
  .form-group {
    margin-bottom: 15px;
    display: flex;
    flex-direction: column;
  }
  
  .form-group label {
    margin-bottom: 5px;
  }
  
  .form-group input {
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
  }
  
  .form-row {
    display: flex;
    justify-content: space-between;
    gap: 10px;
  }
 
  .form-row .form-group {
    flex: 1;
  }

.form-buttons{
  display: flex;
  justify-content: space-between;
  margin-top: 20px;
  gap: 100px;
  font-size: 16px;
}
  
  button {
    padding: 10px 40px;
    border: none;
    border-radius: 5px;
    background-color: #ffae00;
    color: #000000;
    cursor: pointer;
  }
  
  button:hover {
    background-color: #cd0000;
    color: #ffffff;
  }
  
  /***********************************************adres************************************************/
  
  footer {
    margin-top: 390px;
  }
  
  .footer-main {
    background-color: #343a40;
    padding: 20px;
    color: #ffffff;
    display: flex;
    justify-content: left;
    align-items: flex-start;
    flex-direction: column;
    
  }
  
  .footer-left h3 {
    margin: 10px;
    display: flex;
    align-items: center;
    color: #ffae00;
    margin-bottom: 30px;
    text-decoration: none;
  }
  
  .footer-left h3:hover {
    color: #ffffff;
    text-decoration: underline;
  }
  
  .footer-left p {
    margin: 5px 0;
    display: flex;
    align-items: center;
  }
  
  .footer-left i {
    margin-right: 10px;
  }
  
  .footer-bottom {
    background-color: #1b1b1b;
    color: #fff;
    text-align: center;
    padding: 10px;
  }
  
  .footer-bottom a {
    color: #FFCC00;
    text-decoration: none;
  }
  
  .footer-bottom a:hover {
    text-decoration: underline;
    color: #cd0000;
  }
  
  .footer-bottom a:active {
    text-decoration: none;
    color: #ffffff;
  }
  
 
</style>
<!-------------------------------------CSS BİTTİ---------------------------------------->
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

<div style="margin-top: 19px;"> <!-- Fixed header boşluğu -->
    <header class="section-header">
            <ul class="nav_logo">
                <li><a href="panelgiris.php"><h1>HABER</h1></a></li>
                <li><a href="panelgiris.php"><h1><span>RADARI</span></h1></a></li>
            </ul>
    </header>
</div>

<div style="margin-top: 19px;"> <!-- Fixed header boşluğu -->
    <header class="article-header">
            <ul class="nav_menu">
          
                    <li><a href="anasayfa.php">Anasayfa</a></li>
                    <li><a href="sondakika.php">Son Dakika</a></li>
                    <li><a href="dunya.php">Dünya</a></li>
                    <li><a href="spor.php">Spor</a></li>
                    <li><a href="teknoloji.php">Teknoloji</a></li>
                    <li><a href="uyegiris.php">Üye Giriş</a></li>
                    <li><a href="uyekayit.php" class="active">Kayıt ol</a></li>
            </ul>

           
    </header>             
</div>

<!----------------------------------ÜYE KAYIT------------------------------>
<section id="uyegiris" class="uyegiris">
    
    <div class="form-container">
    <div class="form-box-k">
            <h2 class="form-title">Kayıt Ol</h2>
        <form action="uyekayit.php" method="post">    <!---------ÖNEMLİ-------->
                <div class="form-row">
                    <div class="form-group">
                        <label for="adkayit">Ad:</label>
                        <input type="text" id="adkayit" name="adkayit">
                    </div>
                    <div class="form-group">
                        <label for="soyadkayit">Soyad:</label>
                        <input type="text" id="soyadkayit" name="soyadkayit">
                    </div>
                </div>
                <div class="form-group">
                        <label for="epostakayit">E-Posta:</label>
                        <input type="email" id="epostakayit" name="epostakayit">
                    </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="kullaniciadikayit">Kullanıcı Adı:</label>
                        <input type="text" id="kullaniciadikayit" name="kullaniciadikayit">
                    </div>
                    <div class="form-group">
                        <label for="sifrekayit">Şifre:</label>
                        <input type="password" id="sifrekayit" name="sifrekayit">
                    </div>
                </div>
                
                <div class="form-buttons">
                    <button type="submit">Kayıt Ol</button>
                    <button type="reset">İptal</button>
                </div>
           
        </form> <!---------ÖNEMLİ-------->
        </div>   
    </div>
</section>
<!---------------------------(iletişim)-----------------(Footer)--------------------------------------------------->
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
        <p>©<a href="http://localhost/haber_sitesi/html/uyekayit.php">HABER RADARI</a> Tüm Haklar Saklıdır.</p>
    </div>
</footer>
<!---------------------------------------------------------------------------------------------------------------->
</body>
</html>
<!--------------------------------------------------------------PHP------------------------------------------------------------------>
<?php
include("baglanti.php");  // Bağlantı kurdum

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Formdan gelen verileri alalım
    $ad = $_POST["adkayit"];
    $soyad = $_POST["soyadkayit"];
    $eposta = $_POST["epostakayit"];
    $kullaniciadi = $_POST["kullaniciadikayit"];
    $sifre = $_POST["sifrekayit"];

    // SQL sorgusunu hazırlayalım
    $ekle = "INSERT INTO uyeler (uye_ad, uye_soyadi, uye_eposta, uye_kullaniciad, uye_sifre) VALUES (?, ?, ?, ?, ?)";
    $stmt = $baglan->prepare($ekle);
    $stmt->bind_param("sssss", $ad, $soyad, $eposta, $kullaniciadi, $sifre);

    if ($stmt->execute()) {
        echo "<script>alert('Başarılı bir şekilde üye kaydını yaptınız.')</script>";
    } else {
        echo "<script>alert('Kayıt sırasında bir hata oluştu.')</script>";
    }

    $stmt->close();
    $baglan->close();
}

?>



