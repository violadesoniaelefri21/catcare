<?php
// Pengaturan database. Sesuaikan jika MySQL Anda memakai password.
$DB_HOST = 'localhost';
$DB_NAMA = 'db_catcare';
$DB_USER = 'root';
$DB_PASS = '';

try {
    $db = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAMA;charset=utf8mb4", $DB_USER, $DB_PASS);
} catch (PDOException $e) {
    die('Koneksi database gagal. Pastikan MySQL di XAMPP sudah Start dan file database/catcare.sql sudah di-import.');
}
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
