<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Sepet Toplamı</title>
</head>
<body>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $urun_adi = htmlspecialchars(trim($_POST['urun_adi']));
    $indirim_kodu = htmlspecialchars(trim($_POST['indirim_kodu']));
    
    $urun_fiyati = (float) trim($_POST['urun_fiyati']);
    $adet = (int) trim($_POST['adet']);
    $kdv = (float) trim($_POST['kdv']);

    if (empty($urun_adi) || $urun_fiyati <= 0 || $adet <= 0 || $kdv < 20) {
        echo "<p style='color:red;'>Geçersiz veri girişi! Lütfen KDV oranının en az %20 olduğundan ve diğer alanların doldurulduğundan emin olun.</p>";
    } else {
        
        $ara_toplam = $urun_fiyati * $adet;
        $kdv_tutari = $ara_toplam * ($kdv / 100);
        
        $indirim_orani = 0;
        if ($indirim_kodu === "IND20") {
            $indirim_orani = 20;
        } elseif ($indirim_kodu === "IND50") {
            $indirim_orani = 50;
        }

        $indirim_tutari = 0;
        if ($indirim_orani > 0) {
            $indirim_tutari = $ara_toplam * ($indirim_orani / 100);
        }

        $genel_toplam = $ara_toplam + $kdv_tutari - $indirim_tutari;

        echo "<h4>{$urun_adi} için toplam tutar: {$genel_toplam} TL</h4>";
        echo "Birim Fiyat: {$urun_fiyati} TL<br>";
        echo "Adet: {$adet}<br><br>";
        
        echo "Ara Toplam: {$ara_toplam} TL<br>";
        echo "KDV Tutarı: {$kdv_tutari} TL<br>";
        
        if ($indirim_orani > 0) {
            echo "\"{$indirim_kodu}\" indirim kodu uygulanmıştır ve İndirim Tutarı: {$indirim_tutari} TL<br><br>";
        } else {
            echo "<br>";
        }
        
        echo "<strong>Genel Toplam: {$genel_toplam} TL</strong>";
    }

} else {
    echo "<p>Lütfen önce formu doldurun.</p>";
}
?>

<br><br>
<a href="index.html">Geri Dön</a>

</body>
</html>