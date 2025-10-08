<?php
$conn = new mysqli("localhost", "root", "", "parkir_db");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nilai = isset($_POST['nilai']) ? floatval($_POST['nilai']) : 0;

    // tentukan status suhu
    if ($nilai >= 40) {
        $status = "Danger";
    } elseif ($nilai >= 30) {
        $status = "Warning";
    } else {
        $status = "Normal";
    }

    $stmt = $conn->prepare("INSERT INTO suhu (nilai, status, waktu) VALUES (?, ?, NOW())");
    $stmt->bind_param("ds", $nilai, $status);
    $stmt->execute();
    $stmt->close();

    echo "OK";
}
?>