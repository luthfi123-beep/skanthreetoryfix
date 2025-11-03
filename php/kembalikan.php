<?php
session_start();
include "koneksi.php";
header("Content-Type: application/json");

// Pastikan hanya siswa yang bisa mengembalikan
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "siswa") {
    echo json_encode(["message" => "Akses ditolak."]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$id = intval($data["id"] ?? 0);

if (!$id) {
    echo json_encode(["message" => "ID peminjaman tidak valid."]);
    exit;
}

// Ambil data peminjaman
$get = $conn->query("SELECT * FROM peminjaman WHERE id='$id'");
if (!$get || $get->num_rows === 0) {
    echo json_encode(["message" => "Data peminjaman tidak ditemukan."]);
    exit;
}

$row = $get->fetch_assoc();

// Ambil data siswa dari session
$kelas = $_SESSION["kelas"];
$jurusan = $_SESSION["jurusan"] ?? $row["jurusan"]; // fallback kalau jurusan tidak ada di session

if ($row["kelas"] !== $kelas) {
    echo json_encode(["message" => "Kamu tidak bisa mengembalikan alat milik kelas lain."]);
    exit;
}

$id_alat = $row["alat_id"];
$tanggal_pinjam = $row["tanggal_pinjam"];
$tanggal_kembali = date("Y-m-d H:i:s");

// Simpan ke tabel riwayat_peminjaman
$query = "
    INSERT INTO riwayat_peminjaman 
    (nama_siswa, alat_id, kelas, jurusan, tanggal_pinjam, tanggal_kembali)
    VALUES (
        '{$row['nama_siswa']}',
        '$id_alat',
        '{$row['kelas']}',
        '$jurusan',
        '$tanggal_pinjam',
        '$tanggal_kembali'
    )
";

if ($conn->query($query)) {
    // Hapus dari tabel peminjaman
    $conn->query("DELETE FROM peminjaman WHERE id='$id'");

    // Tambahkan stok alat
    $conn->query("UPDATE alat_lab SET jumlah = jumlah + 1 WHERE id='$id_alat'");

    echo json_encode(["message" => "Alat berhasil dikembalikan dan riwayat disimpan!"]);
} else {
    echo json_encode(["message" => "Gagal menyimpan riwayat: " . $conn->error]);
}
?>
