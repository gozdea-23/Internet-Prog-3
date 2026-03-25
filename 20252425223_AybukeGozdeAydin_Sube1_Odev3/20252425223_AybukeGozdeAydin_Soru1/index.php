<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kullanıcı Girişi</title>
</head>
<body>
    <h2>Kullanıcı Giriş Sistemi</h2>
    <form action="kullanici_kontrol.php" method="POST">
        <div>
            <label for="kullanici_adi">Kullanıcı Adı:</label>
            <input type="text" id="kullanici_adi" name="kullanici_adi">
        </div>
        <br>
        <div>
            <label for="sifre">Şifre:</label>
            <input type="password" id="sifre" name="sifre">
        </div>
        <br>
        <button type="submit">Giriş Yap</button>
    </form>
</body>
</html>