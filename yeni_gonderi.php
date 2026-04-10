<?php
include 'config.php';

// Giriş kontrolü
if (!giris_kontrol()) {
    header("Location: giris.php");
    exit();
}

$hata = "";
$basarili = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $baslik = trim($_POST['baslik']);
    $icerik = trim($_POST['icerik']);
    
    if (empty($baslik) || empty($icerik)) {
        $hata = "Başlık ve içerik alanları zorunludur!";
    } else {
        $sql = "INSERT INTO gonderiler (kullanici_id, baslik, icerik) VALUES (?, ?, ?)";
        $stmt = $baglanti->prepare($sql);
        $stmt->bind_param("iss", $_SESSION['kullanici_id'], $baslik, $icerik);
        
        if ($stmt->execute()) {
            $basarili = "Gönderi başarıyla oluşturuldu! Ana sayfaya yönlendiriliyorsunuz...";
            header("refresh:2;url=index.php");
        } else {
            $hata = "Gönderi oluşturulurken bir hata oluştu!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yeni Gönderi Oluştur</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 700px;
            margin: 20px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .header {
            background: white;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header a {
            color: #007bff;
            text-decoration: none;
            padding: 8px 15px;
            background-color: #e9ecef;
            border-radius: 4px;
        }
        .header a:hover {
            background-color: #007bff;
            color: white;
        }
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }
        input[type="text"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 16px;
        }
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
            min-height: 200px;
            resize: vertical;
            font-family: Arial, sans-serif;
            font-size: 14px;
        }
        .btn-group {
            display: flex;
            gap: 10px;
        }
        button {
            background-color: #28a745;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #218838;
        }
        .btn-secondary {
            background-color: #6c757d;
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 4px;
            display: inline-block;
        }
        .btn-secondary:hover {
            background-color: #545b62;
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
    </style>
</head>
<body>
    <div class="header">
        <h2>Yeni Gönderi Oluştur</h2>
        <a href="index.php">← Ana Sayfa</a>
    </div>

    <div class="form-container">
        <?php if (!empty($hata)): ?>
            <div class="hata"><?php echo $hata; ?></div>
        <?php endif; ?>
        
        <?php if (!empty($basarili)): ?>
            <div class="basarili"><?php echo $basarili; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="baslik">Gönderi Başlığı:</label>
                <input type="text" id="baslik" name="baslik" value="<?php echo isset($_POST['baslik']) ? htmlspecialchars($_POST['baslik']) : ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="icerik">Gönderi İçeriği:</label>
                <textarea id="icerik" name="icerik" placeholder="Gönderi içeriğinizi buraya yazın..." required><?php echo isset($_POST['icerik']) ? htmlspecialchars($_POST['icerik']) : ''; ?></textarea>
            </div>
            
            <div class="btn-group">
                <button type="submit">Gönderiyi Kaydet</button>
                <a href="index.php" class="btn-secondary">İptal</a>
            </div>
        </form>
    </div>
</body>
</html>