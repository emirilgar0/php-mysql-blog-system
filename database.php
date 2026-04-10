-- Blog Sistemi Veritabanı
-- phpMyAdmin'de çalıştırılacak SQL kodları

CREATE DATABASE IF NOT EXISTS blog_sistemi;
USE blog_sistemi;

-- Kullanıcılar tablosu
CREATE TABLE kullanicilar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kullanici_adi VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    sifre VARCHAR(32) NOT NULL,
    kayit_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Blog gönderileri tablosu
CREATE TABLE gonderiler (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kullanici_id INT NOT NULL,
    baslik VARCHAR(200) NOT NULL,
    icerik TEXT NOT NULL,
    olusturma_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    guncelleme_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kullanici_id) REFERENCES kullanicilar(id) ON DELETE CASCADE
);

-- Örnek test verisi (isteğe bağlı)
INSERT INTO kullanicilar (kullanici_adi, email, sifre) VALUES 
('test_user', 'test@example.com', MD5('123456'));

INSERT INTO gonderiler (kullanici_id, baslik, icerik) VALUES 
(1, 'İlk Blog Gönderim', 'Bu benim ilk blog gönderim. PHP ve MySQL kullanarak oluşturuldu.');