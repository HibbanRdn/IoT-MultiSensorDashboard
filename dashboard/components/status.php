<?php
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "parkir_db");

$sql = "SELECT status FROM kontrol WHERE device='LED_TV' LIMIT 1";
$result = $conn->query($sql);

if ($row = $result->fetch_assoc()) {
    echo json_encode(["status" => $row['status']]);
} else {
    echo json_encode(["status" => "OFF"]);
}

$conn->close();
?>
