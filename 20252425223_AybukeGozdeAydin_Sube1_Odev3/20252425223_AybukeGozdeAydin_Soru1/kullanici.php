<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Giriş Sonucu</title>
    <style>
        /* ai tarafından eklenen stil */
        .basarili { color: green; font-weight: bold; }
        .hatali { color: red; font-weight: bold; }
    </style>
</head>
<body>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $kullanici_adi = trim($_POST['kullanici_adi']);
    $sifre = trim($_POST['sifre']);

    $kullanici_adi = htmlspecialchars($kullanici_adi);
    $sifre = htmlspecialchars($sifre);

    
    if (empty($kullanici_adi) || empty($sifre)) {
        echo "<p class='hatali'>Lütfen tüm alanları doldurun</p>";
    } 
    else {
    
        if ($kullanici_adi === 'admin' && $sifre === '1234') {
            echo "<p class='basarili'>Giriş başarılı, hoş geldiniz admin</p>";
        } else {
            echo "<p class='hatali'>Kullanıcı adı veya şifre hatalı</p>";
        }
    }
} else {
    echo "<p>Lütfen önce giriş formunu doldurun.</p>";
}
?>

<br>
<a href="index.php">Giriş Sayfasına Dön</a>

</body>
</html>