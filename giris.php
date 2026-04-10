<?php
include 'config.php';

// Zaten giriş yapmışsa ana sayfaya yönlendir
if (giris_kontrol()) {
    header("Location: index.php");
    exit();
}

$hata = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kullanici_adi_email = trim($_POST['kullanici_adi_email']);
    $sifre = $_POST['sifre'];
    
    if (empty($kullanici_adi_email) || empty($sifre)) {
        $hata = "Kullanıcı adı/e-posta ve şifre gereklidir!";
    } else {
        $sifre_hash = md5($sifre);
        
        // Kullanıcı adı veya email ile giriş
        $sql = "SELECT id, kullanici_adi, email FROM kullanicilar WHERE (kullanici_adi = ? OR email = ?) AND sifre = ?";
        $stmt = $baglanti->prepare($sql);
        $stmt->bind_param("sss", $kullanici_adi_email, $kullanici_adi_email, $sifre_hash);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $kullanici = $result->fetch_assoc();
            $_SESSION['kullanici_id'] = $kullanici['id'];
            $_SESSION['kullanici_adi'] = $kullanici['kullanici_adi'];
            header("Location: index.php");
            exit();
        } else {
            $hata = "Kullanıcı adı/e-posta veya şifre hatalı!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş Yap</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 400px;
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
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            background-color: #28a745;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
        }
        button:hover {
            background-color: #218838;
        }
        .hata {
            color: red;
            margin-bottom: 15px;
            padding: 10px;
            background-color: #ffe6e6;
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
        <h2>Giriş Yap</h2>
        
        <?php if (!empty($hata)): ?>
            <div class="hata"><?php echo $hata; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="kullanici_adi_email">Kullanıcı Adı veya E-posta:</label>
                <input type="text" id="kullanici_adi_email" name="kullanici_adi_email" value="<?php echo isset($_POST['kullanici_adi_email']) ? htmlspecialchars($_POST['kullanici_adi_email']) : ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="sifre">Şifre:</label>
                <input type="password" id="sifre" name="sifre" required>
            </div>
            
            <button type="submit">Giriş Yap</button>
        </form>
        
        <div class="link">
            <p>Hesabınız yok mu? <a href="kayit.php">Kayıt Ol</a></p>
        </div>
    </div>
</body>
</html>