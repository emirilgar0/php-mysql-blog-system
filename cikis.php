<?php
session_start();

// Tüm oturum verilerini temizle
$_SESSION = array();

// Oturum cookie'sini de sil
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time()-42000, '/');
}

// Oturumu yok et
session_destroy();

// Ana sayfaya yönlendir
header("Location: index.php");
exit();
?>