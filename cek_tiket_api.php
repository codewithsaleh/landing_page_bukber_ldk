<?php
header('Content-Type: application/json');

// Memuat Konfigurasi Database
require_once 'config.php';

$npm = $_GET['npm'] ?? '';

if (empty($npm)) {
    echo json_encode(['success' => false, 'message' => 'NPM wajib diisi']);
    exit;
}

// Cari data berdasarkan NPM
$stmt = $conn->prepare("SELECT nama, kode_tiket FROM peserta WHERE npm = ?");
$stmt->bind_param("s", $npm);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode([
        'success' => true,
        'data' => [
            'nama' => $row['nama'],
            'kode_tiket' => $row['kode_tiket']
        ]
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Tiket tidak ditemukan. Pastikan NPM benar atau Anda sudah mendaftar.'
    ]);
}

$stmt->close();
$conn->close();
