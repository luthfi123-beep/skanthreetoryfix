<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../vendor/autoload.php';
include __DIR__ . '/../php/koneksi.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

header("Content-Type: application/json");

try {
    // 1️⃣ Pastikan file ada
    if (!isset($_FILES['file']) || $_FILES['file']['error'] != 0) {
        throw new Exception("Tidak ada file yang diupload atau file rusak");
    }

    // 2️⃣ Cek ekstensi
    $allowed = ['xls', 'xlsx'];
    $filename = $_FILES['file']['name'];
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        throw new Exception("Format file harus .xls atau .xlsx");
    }

    // 3️⃣ Simpan sementara
    $targetDir = __DIR__ . "/uploads/";
    if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

    $targetPath = $targetDir . basename($filename);
    if (!move_uploaded_file($_FILES['file']['tmp_name'], $targetPath)) {
        throw new Exception("Gagal memindahkan file upload ke folder uploads/");
    }

    // 4️⃣ Coba baca file Excel
    $spreadsheet = IOFactory::load($targetPath);
    $sheet = $spreadsheet->getActiveSheet();
    $rows = $sheet->toArray(null, true, true, true);

    // Buat file log isi excel
    file_put_contents(__DIR__ . "/debug_upload.txt", print_r($rows, true));

    // 5️⃣ Pastikan jurusan ada di session
    if (!isset($_SESSION['jurusan'])) {
        throw new Exception("Jurusan tidak ditemukan di session admin");
    }
    $jurusan = $_SESSION['jurusan'];

    // 6️⃣ Insert ke database
    $count = 0;
    for ($i = 2; $i <= count($rows); $i++) {
        $nama = trim($rows[$i]['A'] ?? '');
        $kategori = trim($rows[$i]['B'] ?? '');
        $kode = trim($rows[$i]['C'] ?? '');
        $jumlah = trim($rows[$i]['D'] ?? '');
        $kondisi = trim($rows[$i]['E'] ?? '');

        if (empty($nama) || empty($kategori)) {
            file_put_contents(__DIR__ . "/debug_upload.txt", "Lewati baris $i (kosong)\n", FILE_APPEND);
            continue;
        }

        $stmt = $conn->prepare("INSERT INTO alat_lab (nama, kategori, kode, jumlah, kondisi, jurusan) VALUES (?, ?, ?, ?, ?, ?)");
        if (!$stmt) {
            throw new Exception("Prepare gagal: " . $conn->error);
        }

        $stmt->bind_param("sssiss", $nama, $kategori, $kode, $jumlah, $kondisi, $jurusan);
        if (!$stmt->execute()) {
            throw new Exception("Execute gagal di baris $i: " . $stmt->error);
        }

        $count++;
    }

    // 7️⃣ Hapus file setelah selesai
    unlink($targetPath);

    echo json_encode([
        "status" => "success",
        "message" => "Berhasil mengimpor {$count} data untuk jurusan {$jurusan}."
    ]);
} catch (Exception $e) {
    // Jika error, tampilkan pesan yang jelas
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}
?>
