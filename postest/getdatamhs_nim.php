<?php
require 'koneksi.php';

header('Content-Type: application/json');

$nim = isset($_GET['nim']) ? $_GET['nim'] : '';

$sql = "SELECT * FROM mahasiswa WHERE nim = '$nim'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    $data = mysqli_fetch_assoc($result);

    echo json_encode([
        "status" => "success",
        "data" => $data
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Data tidak ditemukan."
    ]);
}

mysqli_close($conn);
?>