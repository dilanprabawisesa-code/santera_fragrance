<?php
// Konfigurasi database
$host = 'localhost';
$dbname = 'santera_fragrance';
$username = 'santera_user';
$password = '123456';

try {
    // Membuat koneksi menggunakan PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    
    // Mengatur mode error PDO menjadi exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch(PDOException $e) {
    // Menampilkan pesan jika koneksi gagal
    die("Koneksi Database Gagal: " . $e->getMessage());
}
?>