<?php
session_start();

require_once __DIR__ . '/../vendor/autoload.php';
include __DIR__ . '/../php/koneksi.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Pastikan user login dan punya jurusan
if (!isset($_SESSION['username']) || !isset($_SESSION['jurusan'])) {
    die("Akses ditolak. Silakan login terlebih dahulu.");
}

$jurusan = $_SESSION['jurusan'];

// Ambil data sesuai jurusan
$query = $conn->prepare("SELECT * FROM alat_lab WHERE jurusan = ?");
$query->bind_param("s", $jurusan);
$query->execute();
$result = $query->get_result();

// Buat file Excel baru
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Header kolom (ubah sesuai struktur tabel)
$headers = ["ID", "Nama", "Kategori", "Kode", "Jumlah", "Kondisi", "Jurusan"];
$col = 'A';
foreach ($headers as $header) {
    $sheet->setCellValue($col . '1', $header);
    $col++;
}

// Isi data
$row = 2;
while ($data = $result->fetch_assoc()) {
    $sheet->setCellValue('A' . $row, $data['id']);
    $sheet->setCellValue('B' . $row, $data['nama']);
    $sheet->setCellValue('C' . $row, $data['kategori']);
    $sheet->setCellValue('D' . $row, $data['kode']);
    $sheet->setCellValue('E' . $row, $data['jumlah']);
    $sheet->setCellValue('F' . $row, $data['kondisi']);
    $sheet->setCellValue('G' . $row, $data['jurusan']);
    $row++;
}

// Buat header bold
$sheet->getStyle('A1:G1')->getFont()->setBold(true);

// Nama file dinamis
$filename = "Data_" . str_replace(" ", "_", $jurusan) . "_" . date("Y-m-d") . ".xlsx";

// Output ke browser
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>