<?php
session_start();
include 'koneksi.php';

// Pastikan user sudah login
if (!isset($_SESSION['username'])) {
    echo "SESSION_ERROR: Anda harus login terlebih dahulu!";
    exit;
}

$nama = $_POST['nama_siswa'] ?? '';
$kelas = $_POST['kelas'] ?? '';
$jurusan = $_SESSION['jurusan'];
$tanggal = date("Y-m-d H:i:s");

// --- CEK APAKAH DATA BERISI SATU ATAU BANYAK ALAT ---
if (isset($_POST['alat_id'])) {
    // 🔹 MODE 1: Pinjam satu alat
    $alat_id = $_POST['alat_id'];

    $sql = "INSERT INTO peminjaman (nama_siswa, kelas, jurusan, alat_id, tanggal_pinjam, status)
            VALUES ('$nama', '$kelas', '$jurusan', '$alat_id', '$tanggal', 'Dipinjam')";
    if ($conn->query($sql)) {
        $updateStok = "UPDATE alat_lab SET jumlah = jumlah - 1 WHERE id = '$alat_id' AND jumlah > 0";
        $conn->query($updateStok);
        echo "✅ Peminjaman alat berhasil disimpan!";
    } else {
        echo "❌ Gagal menyimpan peminjaman: " . $conn->error;
    }

} elseif (isset($_POST['alat_list'])) {
    // 🔹 MODE 2: Pinjam banyak alat (dari keranjang)
    $alat_list = json_decode($_POST['alat_list'], true);

    if (!is_array($alat_list) || count($alat_list) === 0) {
        echo "❌ Tidak ada alat yang dikirim.";
        exit;
    }

    $berhasil = 0;
    foreach ($alat_list as $alat_id) {
        $sql = "INSERT INTO peminjaman (nama_siswa, kelas, jurusan, alat_id, tanggal_pinjam, status)
                VALUES ('$nama', '$kelas', '$jurusan', '$alat_id', '$tanggal', 'Dipinjam')";
        if ($conn->query($sql)) {
            $updateStok = "UPDATE alat_lab SET jumlah = jumlah - 1 WHERE id = '$alat_id' AND jumlah > 0";
            $conn->query($updateStok);
            $berhasil++;
        }
    }

    if ($berhasil > 0) {
        echo "✅ Berhasil meminjam $berhasil alat dari keranjang!";
    } else {
        echo "❌ Tidak ada alat yang berhasil dipinjam.";
    }

} else {
    echo "❌ Data alat tidak ditemukan di request.";
}
?>
