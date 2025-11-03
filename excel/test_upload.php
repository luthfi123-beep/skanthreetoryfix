<?php
// test_upload.php

// Include PhpSpreadsheet manual
require 'vendor/autoload.php';


use PhpOffice\PhpSpreadsheet\IOFactory;

echo "<h2>Test Upload Excel</h2>";

// Cek apakah form di-submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_FILES['file'])) {
        echo "Tidak ada file yang diunggah";
        exit;
    }

    $filePath = $_FILES['file']['tmp_name'];

    try {
        $spreadsheet = IOFactory::load($filePath);
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        echo "<h3>Isi File Excel:</h3>";
        echo "<table border='1' cellpadding='5'>";
        foreach ($rows as $row) {
            echo "<tr>";
            foreach ($row as $cell) {
                echo "<td>".htmlspecialchars($cell)."</td>";
            }
            echo "</tr>";
        }
        echo "</table>";

    } catch (\PhpOffice\PhpSpreadsheet\Reader\Exception $e) {
        echo "Gagal membaca file: " . $e->getMessage();
    }
} else {
    // Form upload
    echo '<form method="post" enctype="multipart/form-data">
            Pilih file Excel: <input type="file" name="file" accept=".xls,.xlsx">
            <button type="submit">Upload</button>
          </form>';
}
