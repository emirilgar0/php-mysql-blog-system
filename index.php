<?php
include 'config.php';

// Silme işlemi
if (isset($_GET['sil']) && giris_kontrol()) {
    $silinecek_id = intval($_GET['sil']);
    $sil_sql = "DELETE FROM gonderiler WHERE id = ? AND kullanici_id = ?";
    $sil_stmt = $baglanti->prepare($sil_sql);
    $sil_stmt->bind_param("ii", $silinecek_id, $_SESSION['kullanici_id']);
    $sil_stmt->execute();
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Sistemi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .header {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .nav a {
            color: #007bff;
            text-decoration: none;
            margin: 0 10px;
            padding: 8px 15px;
            border-radius: 4px;
            background-color: #e9ecef;
        }
        .nav a:hover {
            background-color: #007bff;
            color: white;
        }
        .gonderi-card {
            background: white;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .gonderi-baslik {
            color: #333;
            margin-bottom: 10px;
            font-size: 18px;
            font-weight: bold;
        }
        .gonderi-ozet {
            color: #666;
            margin-bottom: 15px;
            line-height: 1.5;
        }
        .gonderi-actions {
            display: flex;
            gap: 10px;
        }
        .btn {
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 12px;
        }
        .btn-primary { background-color: #007bff; color: white; }
        .btn-warning { background-color: #ffc107; color: black; }
        .btn-danger { background-color: #dc3545; color: white; }
        .btn:hover { opacity: 0.8; }
        .welcome-msg {
            background: white;
            padding: 30px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .no-posts {
            background: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            color: #666;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="nav">
            <h1>Blog Sistemi</h1>
            <div>
                <?php if (giris_kontrol()): ?>
                    <span>Hoş geldin, <?php echo htmlspecialchars($_SESSION['kullanici_adi']); ?>!</span>
                    <a href="yeni_gonderi.php">Yeni Gönderi</a>
                    <a href="cikis.php">Çıkış</a>
                <?php else: ?>
                    <a href="giris.php">Giriş Yap</a>
                    <a href="kayit.php">Kayıt Ol</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php if (giris_kontrol()): ?>
        <!-- Giriş yapan kullanıcı için gönderiler -->
        <?php
        $sql = "SELECT * FROM gonderiler WHERE kullanici_id = ? ORDER BY olusturma_tarihi DESC";
        $stmt = $baglanti->prepare($sql);
        $stmt->bind_param("i", $_SESSION['kullanici_id']);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0):
        ?>
            <?php while ($gonderi = $result->fetch_assoc()): ?>
                <div class="gonderi-card">
                    <div class="gonderi-baslik"><?php echo htmlspecialchars($gonderi['baslik']); ?></div>
                    <div class="gonderi-ozet">
                        <?php 
                        $ozet = substr($gonderi['icerik'], 0, 100);
                        if (strlen($gonderi['icerik']) > 100) $ozet .= "...";
                        echo htmlspecialchars($ozet); 
                        ?>
                    </div>
                    <div class="gonderi-actions">
                        <a href="detay.php?id=<?php echo $gonderi['id']; ?>" class="btn btn-primary">Detay</a>
                        <a href="duzenle.php?id=<?php echo $gonderi['id']; ?>" class="btn btn-warning">Düzenle</a>
                        <a href="index.php?sil=<?php echo $gonderi['id']; ?>" class="btn btn-danger" onclick="return confirm('Bu gönderiyi silmek istediğinizden emin misiniz?')">Sil</a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="no-posts">
                <h3>Henüz gönderi yok</h3>
                <p>İlk gönderinizi oluşturmak için <a href="yeni_gonderi.php">buraya tıklayın</a>.</p>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <!-- Giriş yapmayan kullanıcı için karşılama mesajı -->
        <div class="welcome-msg">
            <h2>Blog Sistemine Hoş Geldiniz!</h2>
            <p>Kendi blog gönderilerinizi oluşturmak ve yönetmek için lütfen giriş yapın veya kayıt olun.</p>
            <div style="margin-top: 20px;">
                <a href="giris.php" style="background-color: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; margin: 0 5px;">Giriş Yap</a>
                <a href="kayit.php" style="background-color: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; margin: 0 5px;">Kayıt Ol</a>
            </div>
        </div>
    <?php endif; ?>
</body>
</html>