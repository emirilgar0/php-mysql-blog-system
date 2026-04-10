<?php
include 'config.php';

// Gönderi ID kontrolü
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$gonderi_id = intval($_GET['id']);

// Giriş yapmış kullanıcı sadece kendi gönderilerini görebilir
if (giris_kontrol()) {
    $sql = "SELECT g.*, k.kullanici_adi FROM gonderiler g 
            JOIN kullanicilar k ON g.kullanici_id = k.id 
            WHERE g.id = ? AND g.kullanici_id = ?";
    $stmt = $baglanti->prepare($sql);
    $stmt->bind_param("ii", $gonderi_id, $_SESSION['kullanici_id']);
} else {
    // Giriş yapılmamışsa ana sayfaya yönlendir
    header("Location: index.php");
    exit();
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: index.php");
    exit();
}

$gonderi = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($gonderi['baslik']); ?> - Blog Detay</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #f5f5f5;
            line-height: 1.6;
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
            margin-left: 5px;
        }
        .header a:hover {
            background-color: #007bff;
            color: white;
        }
        .gonderi-container {
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .gonderi-baslik {
            color: #333;
            margin-bottom: 15px;
            font-size: 28px;
            font-weight: bold;
            border-bottom: 3px solid #007bff;
            padding-bottom: 10px;
        }
        .gonderi-meta {
            color: #666;
            margin-bottom: 25px;
            font-size: 14px;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 4px;
            border-left: 4px solid #007bff;
        }
        .gonderi-icerik {
            color: #444;
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 30px;
            white-space: pre-wrap;
        }
        .gonderi-actions {
            display: flex;
            gap: 10px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        .btn {
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
            font-weight: bold;
        }
        .btn-warning { 
            background-color: #ffc107; 
            color: black; 
        }
        .btn-danger { 
            background-color: #dc3545; 
            color: white; 
        }
        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }
        .btn:hover { 
            opacity: 0.8; 
            transform: translateY(-1px);
            transition: all 0.3s ease;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Gönderi Detayı</h2>
        <div>
            <a href="index.php">← Ana Sayfa</a>
            <?php if (giris_kontrol()): ?>
                <a href="yeni_gonderi.php">Yeni Gönderi</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="gonderi-container">
        <h1 class="gonderi-baslik"><?php echo htmlspecialchars($gonderi['baslik']); ?></h1>
        
        <div class="gonderi-meta">
            <strong>Yazar:</strong> <?php echo htmlspecialchars($gonderi['kullanici_adi']); ?><br>
            <strong>Oluşturulma Tarihi:</strong> <?php echo date('d.m.Y H:i', strtotime($gonderi['olusturma_tarihi'])); ?><br>
            <?php if ($gonderi['guncelleme_tarihi'] != $gonderi['olusturma_tarihi']): ?>
                <strong>Son Güncelleme:</strong> <?php echo date('d.m.Y H:i', strtotime($gonderi['guncelleme_tarihi'])); ?>
            <?php endif; ?>
        </div>
        
        <div class="gonderi-icerik">
            <?php echo htmlspecialchars($gonderi['icerik']); ?>
        </div>
        
        <?php if (giris_kontrol() && $_SESSION['kullanici_id'] == $gonderi['kullanici_id']): ?>
            <div class="gonderi-actions">
                <a href="duzenle.php?id=<?php echo $gonderi['id']; ?>" class="btn btn-warning">Düzenle</a>
                <a href="index.php?sil=<?php echo $gonderi['id']; ?>" class="btn btn-danger" onclick="return confirm('Bu gönderiyi silmek istediğinizden emin misiniz?')">Sil</a>
                <a href="index.php" class="btn btn-secondary">Geri Dön</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>