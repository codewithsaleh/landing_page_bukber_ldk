<?php
session_start();
header('Content-Type: application/json');

// Cek autentikasi
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized / Belum Login']);
    exit;
}

// Memuat Konfigurasi Database
require_once 'config.php';

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'get_stats':
        // Hitung total peserta
        $result_peserta = $conn->query("SELECT COUNT(*) as total FROM peserta");
        $row_peserta = $result_peserta->fetch_assoc();
        $total_peserta = $row_peserta['total'];

        // Ambil total donasi
        $result_donasi = $conn->query("SELECT key_value FROM pengaturan WHERE key_name = 'total_donasi'");
        $total_donasi = 0;
        if ($result_donasi->num_rows > 0) {
            $row_donasi = $result_donasi->fetch_assoc();
            $total_donasi = $row_donasi['key_value'];
        }

        echo json_encode([
            'success' => true,
            'total_peserta' => $total_peserta,
            'total_donasi' => $total_donasi
        ]);
        break;

    case 'update_donasi':
        $donasi_baru = $_POST['donasi'] ?? '';

        if ($donasi_baru === '') {
            echo json_encode(['success' => false, 'message' => 'Nominal harus diisi']);
            exit;
        }

        $stmt = $conn->prepare("UPDATE pengaturan SET key_value = ? WHERE key_name = 'total_donasi'");
        $stmt->bind_param("s", $donasi_baru);

        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal mengupdate donasi']);
        }
        $stmt->close();
        break;

    case 'update_slide2_blur':
        $blur_status = isset($_POST['blur_status']) ? (int)$_POST['blur_status'] : 1;

        // Cek apakah key sudah ada
        $cek = $conn->query("SELECT id FROM pengaturan WHERE key_name = 'slide2_blur'");
        if ($cek->num_rows > 0) {
            $stmt = $conn->prepare("UPDATE pengaturan SET key_value = ? WHERE key_name = 'slide2_blur'");
        } else {
            $stmt = $conn->prepare("INSERT INTO pengaturan (key_name, key_value) VALUES ('slide2_blur', ?)");
        }
        $stmt->bind_param("s", $blur_status);

        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal mengupdate status blur']);
        }
        $stmt->close();
        break;

    case 'verify_ticket':
        $kode_tiket = $_GET['kode_tiket'] ?? '';

        if (empty($kode_tiket)) {
            echo json_encode(['success' => false, 'message' => 'Kode tiket tidak boleh kosong']);
            exit;
        }

        $stmt = $conn->prepare("SELECT * FROM peserta WHERE kode_tiket = ?");
        $stmt->bind_param("s", $kode_tiket);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $data = $result->fetch_assoc();
            echo json_encode(['success' => true, 'data' => $data]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Tiket tidak ditemukan']);
        }

        $stmt->close();
        break;

    case 'get_participants':
        $result = $conn->query("SELECT * FROM peserta ORDER BY created_at DESC");
        $participants = [];

        while ($row = $result->fetch_assoc()) {
            // Anti-XSS (Encode before sending to frontend)
            $row['nama'] = htmlspecialchars($row['nama'], ENT_QUOTES, 'UTF-8');
            $row['npm'] = htmlspecialchars($row['npm'], ENT_QUOTES, 'UTF-8');
            $row['angkatan'] = htmlspecialchars($row['angkatan'], ENT_QUOTES, 'UTF-8');

            $participants[] = $row;
        }

        echo json_encode(['success' => true, 'data' => $participants]);
        break;

    case 'delete':
        $id = $_POST['id'] ?? '';
        if (empty($id)) {
            echo json_encode(['success' => false, 'message' => 'ID kosong']);
            exit;
        }

        $stmt = $conn->prepare("SELECT bukti FROM peserta WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) {
            if (file_exists($row['bukti'])) {
                unlink($row['bukti']);
            }
        }
        $stmt->close();

        $stmt = $conn->prepare("DELETE FROM peserta WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menghapus']);
        }
        $stmt->close();
        break;

    case 'bulk_delete':
        $ids = $_POST['ids'] ?? '';
        if (empty($ids)) {
            echo json_encode(['success' => false, 'message' => 'IDs kosong']);
            exit;
        }
        $id_array = explode(',', $ids);

        foreach ($id_array as $id) {
            $id = intval($id);
            if ($id <= 0) continue; // Skip invalid IDs

            // Delete image file first
            $stmt = $conn->prepare("SELECT bukti FROM peserta WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($row = $res->fetch_assoc()) {
                if (!empty($row['bukti']) && file_exists($row['bukti'])) {
                    unlink($row['bukti']);
                }
            }
            $stmt->close();

            // Secure Delete using Prepared Statement to prevent SQLi
            $stmt_del = $conn->prepare("DELETE FROM peserta WHERE id = ?");
            $stmt_del->bind_param("i", $id);
            $stmt_del->execute();
            $stmt_del->close();
        }
        echo json_encode(['success' => true]);
        break;

    case 'edit':
        $id = $_POST['id'] ?? '';
        $nama = $_POST['nama'] ?? '';
        $npm = $_POST['npm'] ?? '';
        $angkatan = $_POST['angkatan'] ?? '';

        if (empty($id) || empty($nama) || empty($npm) || empty($angkatan)) {
            echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
            exit;
        }

        // Encode string to prevent Stored XSS if raw strings are directly output elsewhere without htmlspecialchars
        $nama_safe = htmlspecialchars($nama, ENT_QUOTES, 'UTF-8');
        $npm_safe = htmlspecialchars($npm, ENT_QUOTES, 'UTF-8');
        $angkatan_safe = htmlspecialchars($angkatan, ENT_QUOTES, 'UTF-8');

        $stmt = $conn->prepare("UPDATE peserta SET nama=?, npm=?, angkatan=? WHERE id=?");
        $stmt->bind_param("ssii", $nama_safe, $npm_safe, $angkatan_safe, $id);
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal mengedit data']);
        }
        $stmt->close();
        break;

    case 'export_csv':
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=Data_Peserta_Bukber_LDK_' . date('Ymd_His') . '.csv');
        $output = fopen('php://output', 'w');

        // CSV Header
        fputcsv($output, array('ID', 'NPM', 'Nama Pendaftar', 'Angkatan', 'Kode Tiket', 'Waktu Daftar', 'Link Bukti'));

        $result = $conn->query("SELECT * FROM peserta ORDER BY created_at DESC");
        while ($row = $result->fetch_assoc()) {
            fputcsv($output, array(
                $row['id'],
                $row['npm'],
                $row['nama'],
                $row['angkatan'],
                $row['kode_tiket'],
                $row['created_at'],
                'http://localhost/bukber_ldk/' . $row['bukti']
            ));
        }
        fclose($output);
        exit;
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Action tidak valid']);
        break;
}

$conn->close();
