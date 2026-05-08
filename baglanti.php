<?php

//veritabanı bağlantısı oluşturdum ve veri tabanımı seçtim

$vt_sunucu="localhost";
$vt_kullanici="root";
$vt_sifre="";
$vt_adi="habersitesi";

$baglan=mysqli_connect($vt_sunucu, $vt_kullanici, $vt_sifre, $vt_adi);

if(!$baglan)
{

    die("Veritabanı bağlantı işlemi başarısız.".mysqli_connect_error());

}

?>
