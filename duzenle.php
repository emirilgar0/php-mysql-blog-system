<?php
include 'config.php';

// Giriş kontrolü
if (!giris_kontrol()) {
    header("Location: giris.php");
    exit();
}

// Gönderi ID kontrolü
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$gonderi_id = intval($_GET['id']);

// Gönderiyi getir ve yetki kontrolü yap
$sql = "SELECT * FROM gonderiler WHERE id = ? AND kullanici_id = ?";
$stmt = $baglanti->prepare($sql);
$stmt->bind_param("ii", $gonderi_id, $_SESSION['kullanici_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: index.php");
    exit();
}

$gonderi = $result->fetch_assoc();
$hata = "";
$basarili = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $baslik = trim($_POST['baslik']);
    $icerik = trim($_POST['icerik']);
    
    if (empty($baslik) || empty($icerik)) {
        $hata = "Başlık ve içerik alanları zorunludur!";
    } else {
        $update_sql = "UPDATE gonderiler SET baslik = ?, icerik = ? WHERE id = ? AND kullanici_id = ?";
        $update_stmt = $baglanti->prepare($update_sql);
        $update_stmt->bind_param("ssii", $baslik, $icerik, $gonderi_id, $_SESSION['kullanici_id']);
        
        if ($update_stmt->execute()) {
            $basarili = "Gönderi başarıyla güncellendi! Ana sayfaya yönlendiriliyorsunuz...";
            // Güncellenen veriyi al
            $gonderi['baslik'] = $baslik;
            $gonderi['icerik'] = $icerik;
            header("refresh:2;url=index.php");
        } else {
            $hata = "Gönderi güncellenirken bir hata oluştu!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gönderi Düzenle</title>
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
            background-color: #ffc107;
            color: black;
            padding: 12px 25px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
        }
        button:hover {
            background-color: #e0a800;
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
        <h2>Gönderi Düzenle</h2>
        <div>
            <a href="detay.php?id=<?php echo $gonderi['id']; ?>">← Gönderi Detay</a>
            <a href="index.php">Ana Sayfa</a>
        </div>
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
                <input type="text" id="baslik" name="baslik" value="<?php echo htmlspecialchars($gonderi['baslik']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="icerik">Gönderi İçeriği:</label>
                <textarea id="icerik" name="icerik" required><?php echo htmlspecialchars($gonderi['icerik']); ?></textarea>
            </div>
            
            <div class="btn-group">
                <button type="submit">Değişiklikleri Kaydet</button>
                <a href="detay.php?id=<?php echo $gonderi['id']; ?>" class="btn-secondary">İptal</a>
            </div>
        </form>
    </div>
</body>
</html>