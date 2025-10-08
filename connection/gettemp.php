<?php
require 'db.php';
header('Content-Type: application/json; charset=utf-8');

try {
    // Ambil 50 data terakhir (dari yang terbaru ke lama)
    $stmt = $db->query("SELECT id, nilai, status, waktu 
                        FROM suhu 
                        ORDER BY waktu DESC 
                        LIMIT 50");
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Balik urutan supaya grafik dari lama -> terbaru
    $data = array_reverse($data);

    echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "error" => $e->getMessage()
    ]);
}