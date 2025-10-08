<?php
$conn = new mysqli("localhost", "root", "", "parkir_db");
$res = $conn->query("SELECT * FROM kontrol_log ORDER BY id DESC LIMIT 10");

$data = [];
while($row = $res->fetch_assoc()){
    $data[] = $row;
}
header('Content-Type: application/json');
echo json_encode($data);
