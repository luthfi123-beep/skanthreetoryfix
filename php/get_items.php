<?php
session_start();
include 'koneksi.php';
header('Content-Type: application/json');

if (!isset($_SESSION['jurusan'])) {
    echo json_encode(['error' => 'Jurusan tidak ditemukan di sesi']);
    exit;
}

$jurusan = $_SESSION['jurusan'];
$kategori = $_GET['kategori'] ?? 'Semua';

if ($kategori === 'Semua') {
    $stmt = $conn->prepare("SELECT * FROM alat_lab WHERE jurusan = ? ORDER BY id DESC");
    $stmt->bind_param("s", $jurusan);
} else {
    $stmt = $conn->prepare("SELECT * FROM alat_lab WHERE jurusan = ? AND kategori = ? ORDER BY id DESC");
    $stmt->bind_param("ss", $jurusan, $kategori);
}

$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_all(MYSQLI_ASSOC);

echo json_encode($data);
