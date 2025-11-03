    <?php
    session_start();
    include "koneksi.php";
    header("Content-Type: application/json");

    $role = $_SESSION["role"];
    $jurusan = $_SESSION["jurusan"] ?? "";
    $kelas = $_SESSION["kelas"] ?? "";
// --- ADMIN JURUSAN (admintkj, admindpib, dll)
if (substr($role, 0, 5) === "admin") {
    // Admin jurusan hanya lihat data sesuai jurusannya
    $query = "
        SELECT p.*, a.nama AS nama_alat, a.gambar
        FROM peminjaman p
        JOIN alat_lab a ON p.alat_id = a.id
        WHERE p.jurusan = '$jurusan'
        ORDER BY p.tanggal_pinjam DESC
    ";

// --- SISWA
} elseif ($role === "siswa") {
    // Siswa hanya lihat data sesuai kelasnya
    $query = "
        SELECT p.*, a.nama AS nama_alat, a.gambar
        FROM peminjaman p
        JOIN alat_lab a ON p.alat_id = a.id
        WHERE p.kelas = '$kelas'
        ORDER BY p.tanggal_pinjam DESC
    ";
    }

    $result = $conn->query($query);

    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    echo json_encode($data);
    ?>
