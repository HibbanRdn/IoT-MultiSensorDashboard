<?php
$conn = new mysqli("localhost", "root", "", "parkir_db");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

if (isset($_POST['status'])) {
    $status = $_POST['status'] == "ON" ? "ON" : "OFF";

    $sql = "INSERT INTO kontrol (device, status) 
            VALUES ('LED_TV', '$status')
            ON DUPLICATE KEY UPDATE status='$status', updated_at=NOW()";

    $conn->query($sql);
}

// kalau memang mau balik ke dashboard
header("Location: admin_index.php");
exit;
?>
