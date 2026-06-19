<?php
// Oturumu (Session) baþlatýyoruz. Kullanýcý giriþ kontrolleri için þart.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Veritabaný baðlantý bilgileri
$host     = 'localhost';
$db_name  = 'SchoolVisitingDB';
$username = 'root';
$password = ''; // XAMPP varsayýlan þifresi boþtur
$charset  = 'utf8mb4';

// DSN (Data Source Name) ayarý
$dsn = "mysql:host=$host;dbname=$db_name;charset=$charset";

// PDO Güvenlik ve Hata Ayýklama Seçenekleri
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Hatalarý yakalamak için istisna fýrlatýr
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Verileri iliþkisel dizi (array) olarak döner
    PDO::ATTR_EMULATE_PREPARES   => false,                  // SQL Injection güvenliði için gerçek hazý deðerler kullanýr
];

try {
    // Veritabaný baðlantýsýný kuruyoruz
    $db = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    // Baðlantý hatasý olursa ekrana kibar bir hata basýp sistemi durdurur
    die("Veritabaný baðlantýsý baþarýsýz oldu: " . $e->getMessage());
}
?>