<?php
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "parkir_db");

if ($conn->connect_error) {
    echo json_encode(['success' => false, 'error' => $conn->connect_error]);
    exit;
}

// Tentukan device dari query string (?device=1 atau ?device=2)
$device = isset($_GET['device']) ? intval($_GET['device']) : 0;

if ($device === 1) {
    // Device 1
    $sql = "SELECT jarak, status, waktu, device 
            FROM parkir 
            WHERE device='Device1' 
            ORDER BY id DESC LIMIT 20";
} elseif ($device === 2) {
    // Device 2
    $sql = "SELECT jarak, status, waktu, device 
            FROM parkir 
            WHERE device='Device2' 
            ORDER BY id DESC LIMIT 20";
} else {
    // Default = semua data
    $sql = "SELECT jarak, status, waktu, device 
            FROM parkir 
            ORDER BY id DESC LIMIT 20";
}

$result = $conn->query($sql);

$data = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

echo json_encode(array_reverse($data)); // data terbaru di belakang (urutan waktu naik)
$conn->close();
?>
