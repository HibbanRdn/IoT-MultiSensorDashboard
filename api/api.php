<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

// ========================================
// API untuk IoT Parking + Monitoring Suhu
// ========================================

require 'db.php';
require 'accounting_helper.php';

$action = $_REQUEST['action'] ?? 'submit';

try {
    if ($action === 'submit') {
        $jarak  = isset($_REQUEST['jarak']) && is_numeric($_REQUEST['jarak']) ? intval($_REQUEST['jarak']) : null;
        $status = isset($_REQUEST['status']) ? trim($_REQUEST['status']) : null;
        $suhu   = isset($_REQUEST['suhu']) && is_numeric($_REQUEST['suhu']) ? floatval($_REQUEST['suhu']) : null;
        $device = isset($_REQUEST['device']) ? trim($_REQUEST['device']) : null;   // <-- ambil dari request

        $response = [];

        if ($device === null || $device === '') {
            $device = "Device2"; // fallback
        }

        // ====== Simpan data parkir ======
        if ($jarak !== null) {
            // Kalau status kosong, hitung otomatis
            if ($status === null || $status === '') {
                if ($jarak < 10) {
                    $status = "Dekat";
                } elseif ($jarak < 20) {
                    $status = "Sedang";
                } else {
                    $status = "Jauh";
                }
            }

            $stmt = $db->prepare("INSERT INTO parkir (jarak, status, device) VALUES (?, ?, ?)");
            $stmt->execute([$jarak, $status, $device]);
            $response['parkir'] = "OK";
        }

        // ====== Simpan data suhu ======
        if ($suhu !== null) {
            $kategori = "Normal";
            if ($suhu > 31) $kategori = "Warning";
            if ($suhu > 32) $kategori = "Danger";

            $stmt2 = $db->prepare("INSERT INTO suhu (nilai, status, device) VALUES (?, ?, ?)");
            $stmt2->execute([$suhu, $kategori, $device]);
            $response['suhu'] = "OK";
        }

        // Logging
        log_api_request('submit', $_SERVER['REMOTE_ADDR'], $_REQUEST);

        echo json_encode([
            'success' => !empty($response),
            'device' => $device,
            'data' => $response
        ]);
        exit;
    }

    echo json_encode(['success' => false, 'message' => 'Action tidak valid']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    exit;
}

// Jika action tidak dikenali
echo json_encode(['success' => false, 'message' => 'Action tidak valid']);
exit;
?>
