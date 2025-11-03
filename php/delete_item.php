<?php
include 'koneksi.php';
header('Content-Type: application/json');

$id = $_POST['id'];
$sql = "DELETE FROM alat_lab WHERE id=$id";

if ($conn->query($sql)) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "message" => $conn->error]);
}
?>
