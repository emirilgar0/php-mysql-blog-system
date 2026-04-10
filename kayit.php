<?php
include 'config.php';

$hata = "";
$basarili = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kullanici_adi = trim($_POST['kullanici_adi']);
    $email = trim($_POST['email']);
    $sifre = $_POST['sifre'];
    $sifre_tekrar = $_POST['sifre_tekrar'];
    
    // Form kontrolü
    if (empty($kullanici_adi) || empty($email) || empty($sifre) || empty($sifre_tekrar)) {
        $hata = "Tüm alanları doldurmanız gerekiyor!";
    } elseif ($sifre !== $sifre_tekrar) {
        $hata = "Şifreler eşleşmiyor!";
    } elseif (strlen($sifre) < 6) {
        $hata = "Şifre en az 6 karakter olmalıdır!";
    } else {
        // Kullanıcı adı ve email kontrolü
        $kontrol_sql = "SELECT id FROM kullanicilar WHERE kullanici_adi = ? OR email = ?";
        $kontrol_stmt = $baglanti->prepare($kontrol_sql);
        $kontrol_stmt->bind_param("ss", $kullanici_adi, $email);
        $kontrol_stmt->execute();
        $kontrol_result = $kontrol_stmt->get_result();
        
        if ($kontrol_result->num_rows > 0) {
            $hata = "Bu kullanıcı adı veya email zaten kullanılıyor!";
        } else {
            // Şifreyi hashle ve kaydet
            $sifre_hash = md5($sifre);
            $kayit_sql = "INSERT INTO kullanicilar (kullanici_adi, email, sifre) VALUES (?, ?, ?)";
            $kayit_stmt = $baglanti->prepare($kayit_sql);
            $kayit_stmt->bind_param("sss", $kullanici_adi, $email, $sifre_hash);
            
            if ($kayit_stmt->execute()) {
                $basarili = "Kayıt başarılı! Giriş sayfasına yönlendiriliyorsunuz...";
                header("refresh:2;url=giris.php");
            } else {
                $hata = "Kayıt işlemi başarısız!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kullanıcı Kayıt</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 500px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            background-color: #007bff;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
        }
        button:hover {
            background-color: #0056b3;
        }
        .hata {
            color: red;
            margin-bottom: 15px;
            padding: 10px;
            background-color: #ffe6e6;
            border-radius: 4px;
        }
        .basarili {
            color: green;
            margin-bottom: 15px;
            padding: 10px;
            background-color: #e6ffe6;
            border-radius: 4px;
        }
        .link {
            text-align: center;
            margin-top: 15px;
        }
        .link a {
            color: #007bff;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Kullanıcı Kayıt</h2>
        
        <?php if (!empty($hata)): ?>
            <div class="hata"><?php echo $hata; ?></div>
        <?php endif; ?>
        
        <?php if (!empty($basarili)): ?>
            <div class="basarili"><?php echo $basarili; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="kullanici_adi">Kullanıcı Adı:</label>
                <input type="text" id="kullanici_adi" name="kullanici_adi" value="<?php echo isset($_POST['kullanici_adi']) ? htmlspecialchars($_POST['kullanici_adi']) : ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="email">E-posta:</label>
                <input type="email" id="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="sifre">Şifre:</label>
                <input type="password" id="sifre" name="sifre" required>
            </div>
            
            <div class="form-group">
                <label for="sifre_tekrar">Şifre Tekrar:</label>
                <input type="password" id="sifre_tekrar" name="sifre_tekrar" required>
            </div>
            
            <button type="submit">Kayıt Ol</button>
        </form>
        
        <div class="link">
            <p>Zaten hesabınız var mı? <a href="giris.php">Giriş Yap</a></p>
        </div>
    </div>
</body>
</html>