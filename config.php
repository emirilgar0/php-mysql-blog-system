<?php
// Veritabanı bağlantı ayarları
$servername = "localhost";
$username = "root";
$password = "";
$database = "blog_sistemi";

// MySQL bağlantısı
$baglanti = new mysqli($servername, $username, $password, $database);

// Bağlantı kontrolü
if ($baglanti->connect_error) {
    die("Veritabanı bağlantısı başarısız: " . $baglanti->connect_error);
}

// Türkçe karakter desteği için charset ayarı
$baglanti->set_charset("utf8");

// Oturum başlatma
session_start();

// Giriş kontrolü fonksiyonu
function giris_kontrol() {
    return isset($_SESSION['kullanici_id']);
}

// Kullanıcı bilgilerini getir
function kullanici_bilgi($baglanti, $kullanici_id) {
    $sql = "SELECT * FROM kullanicilar WHERE id = ?";
    $stmt = $baglanti->prepare($sql);
    $stmt->bind_param("i", $kullanici_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}
?>