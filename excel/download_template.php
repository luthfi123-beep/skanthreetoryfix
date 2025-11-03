<?php
require_once __DIR__ . '/../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

// Buat spreadsheet baru
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Template Data');

// Header kolom (tanpa jurusan)
$headers = ['NAMA', 'KATEGORI', 'KODE', 'JUMLAH', 'KONDISI'];
$sheet->fromArray($headers, NULL, 'A1');

// Data referensi
$kategoriList = ['alat', 'jaringan', 'komputer', 'listrik', 'mesin', 'bangunan', 'energi'];
$kondisiList = ['Baik', 'Perlu Perbaikan', 'Rusak'];

// Buat sheet kedua untuk referensi dropdown
$refSheet = $spreadsheet->createSheet();
$refSheet->setTitle('Referensi');

// Isi referensi kategori
$row = 1;
foreach ($kategoriList as $item) {
    $refSheet->setCellValue("A{$row}", $item);
    $row++;
}

// Isi referensi kondisi
$row = 1;
foreach ($kondisiList as $item) {
    $refSheet->setCellValue("C{$row}", $item);
    $row++;
}

// Sembunyikan sheet referensi
$refSheet->setSheetState(\PhpOffice\PhpSpreadsheet\Worksheet\Worksheet::SHEETSTATE_HIDDEN);

// Tambahkan dropdown validasi
for ($i = 2; $i <= 100; $i++) {
    // KATEGORI (kolom B)
    $valKategori = $sheet->getCell("B{$i}")->getDataValidation();
    $valKategori->setType(DataValidation::TYPE_LIST);
    $valKategori->setErrorStyle(DataValidation::STYLE_STOP);
    $valKategori->setAllowBlank(false);
    $valKategori->setShowDropDown(true);
    $valKategori->setFormula1('Referensi!$A$1:$A$' . count($kategoriList));

    // KONDISI (kolom E)
    $valKondisi = $sheet->getCell("E{$i}")->getDataValidation();
    $valKondisi->setType(DataValidation::TYPE_LIST);
    $valKondisi->setErrorStyle(DataValidation::STYLE_STOP);
    $valKondisi->setAllowBlank(false);
    $valKondisi->setShowDropDown(true);
    $valKondisi->setFormula1('Referensi!$C$1:$C$' . count($kondisiList));
}

// Atur lebar kolom agar rapi
foreach (range('A', 'E') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Simpan dan kirim file ke browser
$filename = 'template_data_lab.xlsx';
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$filename\"");
$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
