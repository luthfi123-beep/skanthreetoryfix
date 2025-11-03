<?php
include "koneksi.php";
header("Content-Type: application/json");

$result = $conn->query("
    SELECT 
        r.id,
        r.nama_peminjam,
        r.kelas,
        a.nama AS nama_alat,
        r.tanggal_pinjam,
        r.tanggal_kembali,
        r.status
    FROM riwayat_peminjaman r
    JOIN alat_lab a ON r.alat_id = a.id
    ORDER BY r.tanggal_kembali DESC
");

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>
