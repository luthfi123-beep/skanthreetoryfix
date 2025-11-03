<?php
include "koneksi.php";

$id = $_POST['id'];
$nama = $_POST['nama'];
$kategori = $_POST['kategori'];
$kode = $_POST['kode'];
$jumlah = $_POST['jumlah'];
$kondisi = $_POST['kondisi'];

$gambarSql = '';
if (!empty($_FILES['gambar']['name'])) {
    $targetDir = "../uploads/";
    if (!file_exists($targetDir)) mkdir($targetDir, 0777, true);

    $fileName = time() . "_" . basename($_FILES['gambar']['name']);
    $targetFile = $targetDir . $fileName;

    if (move_uploaded_file($_FILES['gambar']['tmp_name'], $targetFile)) {
        $gambarSql = ", gambar='uploads/$fileName'";
    }
}

$query = "UPDATE alat_lab 
          SET nama='$nama', kategori='$kategori', kode='$kode', jumlah='$jumlah', kondisi='$kondisi' $gambarSql 
          WHERE id='$id'";

if (mysqli_query($conn, $query)) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
}
?>
