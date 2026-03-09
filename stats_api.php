<?php
header('Content-Type: application/json');

// Memuat Konfigurasi Database
require_once 'config.php';

// Hitung total peserta nyata
$result_peserta = $conn->query("SELECT COUNT(*) as total FROM peserta");
$row_peserta = $result_peserta->fetch_assoc();
$total_peserta = $row_peserta['total'];

// Ambil total donasi nyata dari input admin
$result_donasi = $conn->query("SELECT key_value FROM pengaturan WHERE key_name = 'total_donasi'");
$total_donasi = 0;
if ($result_donasi->num_rows > 0) {
    $row_donasi = $result_donasi->fetch_assoc();
    $total_donasi = $row_donasi['key_value'];
}

// Ambil status blur slide 2 (default 1 / blur)
$result_blur = $conn->query("SELECT key_value FROM pengaturan WHERE key_name = 'slide2_blur'");
$slide2_blur = 1;
if ($result_blur->num_rows > 0) {
    $row_blur = $result_blur->fetch_assoc();
    $slide2_blur = (int)$row_blur['key_value'];
}

echo json_encode([
    'success' => true,
    'total_peserta' => $total_peserta,
    'total_donasi' => $total_donasi,
    'slide2_blur' => $slide2_blur
]);

$conn->close();
