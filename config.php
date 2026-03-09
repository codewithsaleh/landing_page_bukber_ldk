<?php
// Konfigurasi Database
$host = 'localhost';
$user = 'root';
$pass = ''; // Biarkan kosong jika di localhost Laragon / XAMPP
$db   = 'bukber_ldk';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Koneksi database gagal']);
    exit;
}
