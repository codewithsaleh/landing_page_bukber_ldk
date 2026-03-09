<?php
header('Content-Type: application/json');

// Memuat Konfigurasi Database
require_once 'config.php';

// Mengambil data dari request
$npm = $_POST['npm'] ?? '';
$nama = $_POST['nama'] ?? '';
$angkatan = $_POST['angkatan'] ?? '';

if (empty($npm) || empty($nama) || empty($angkatan)) {
    echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
    exit;
}

// Handle Upload Bukti Pembayaran
$bukti_path = '';
if (isset($_FILES['bukti']) && $_FILES['bukti']['error'] == UPLOAD_ERR_OK) {
    $upload_dir = 'uploads/';

    // Buat folder jika belum ada
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // Security 1: Batasan Ekstensi File
    $allowed_extensions = ['jpg', 'jpeg', 'png'];
    $file_ext = strtolower(pathinfo($_FILES['bukti']['name'], PATHINFO_EXTENSION));

    if (!in_array($file_ext, $allowed_extensions)) {
        echo json_encode(['success' => false, 'message' => 'Hanya file gambar (JPG, JPEG, PNG) yang diizinkan']);
        exit;
    }

    // Security 2: Batasan Ukuran File (Max 5MB)
    $max_size = 5 * 1024 * 1024; // 5MB in bytes
    if ($_FILES['bukti']['size'] > $max_size) {
        echo json_encode(['success' => false, 'message' => 'Ukuran gambar maksimal 5MB']);
        exit;
    }

    // Security 3: Randomize file name (Mencegah eksekusi file bernama bahaya & duplikasi)
    $file_name = bin2hex(random_bytes(8)) . '_' . time() . '.' . $file_ext;
    $bukti_path = $upload_dir . $file_name;

    // Pindahkan file ke folder uploads dengan move_uploaded_file (Aman dari path traversal jika upload_dir fix)
    if (!move_uploaded_file($_FILES['bukti']['tmp_name'], $bukti_path)) {
        echo json_encode(['success' => false, 'message' => 'Gagal mengupload bukti pembayaran']);
        exit;
    }
} else if (isset($_FILES['bukti']) && $_FILES['bukti']['error'] != UPLOAD_ERR_NO_FILE) {
    // If there is an upload error other than "no file uploaded"
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan saat mengupload bukti pembayaran.']);
    exit;
}

// Cek apakah NPM sudah terdaftar sebelumnya
$check_stmt = $conn->prepare("SELECT id FROM peserta WHERE npm = ? LIMIT 1");
$check_stmt->bind_param("s", $npm);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'NPM ini sudah terdaftar.']);
    $check_stmt->close();
    $conn->close();
    exit;
}
$check_stmt->close();

// Generate Kode Tiket
$randomString = strtoupper(substr(md5(uniqid(rand(), true)), 0, 4));
$dateStr = date('is'); // Menit dan Detik saat ini
$kode_tiket = "LDK-{$randomString}{$dateStr}";

// Simpan data ke Database
$stmt = $conn->prepare("INSERT INTO peserta (npm, nama, angkatan, bukti, kode_tiket) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("ssiss", $npm, $nama, $angkatan, $bukti_path, $kode_tiket);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'kode_tiket' => $kode_tiket]);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal menyimpan data pendaftaran']);
}

$stmt->close();
$conn->close();
