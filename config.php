<?php
// Konfigurasi Sesi: Pastikan cookie berakhir saat browser ditutup (lifetime = 0)
// Menggunakan session_set_cookie_params lebih reliabel daripada ini_set
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => '', 
    'secure' => false, // Set ke true jika website sudah menggunakan HTTPS
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start(); // Start the session

// Aktifkan pelaporan error untuk debugging (opsional, bisa dihapus setelah masalah teratasi)
error_reporting(E_ALL);
ini_set('display_errors', 1);
// Database Configuration for XAMPP
// config.php - Database Configuration for XAMPP
$host = "localhost";
$user = "root";
$pass = "";
$db   = "bumdes_db";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
}   catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
