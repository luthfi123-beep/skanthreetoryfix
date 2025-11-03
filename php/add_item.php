<?php
session_start();
include 'koneksi.php';
header('Content-Type: application/json');

if (!isset($_SESSION['jurusan'])) {
    echo json_encode(['status' => 'error', 'message' => 'Jurusan tidak ditemukan']);
    exit;
}

$nama = $_POST['nama'];
$kategori = $_POST['kategori'];
$kode = $_POST['kode'];
$jumlah = $_POST['jumlah'];
$kondisi = $_POST['kondisi'];
$jurusan = $_SESSION['jurusan']; // jurusan otomatis dari sesi

// upload gambar
$gambar = '';
if (!empty($_FILES['gambar']['name'])) {
    $target_dir = "../uploads/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
    $gambar = $target_dir . basename($_FILES['gambar']['name']);
    move_uploaded_file($_FILES['gambar']['tmp_name'], $gambar);
}

$stmt = $conn->prepare("INSERT INTO alat_lab (nama, kategori, kode, jumlah, kondisi, gambar, jurusan) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssisss", $nama, $kategori, $kode, $jumlah, $kondisi, $gambar, $jurusan);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => $stmt->error]);
}
