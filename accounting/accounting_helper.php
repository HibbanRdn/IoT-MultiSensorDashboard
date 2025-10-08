<?php
// ========================================
// Accounting Helper
// ========================================
// Fungsi untuk mencatat aktivitas API & User
// ========================================

require_once 'db.php'; // koneksi PDO ($db)

function log_accounting($user_id, $username, $action, $endpoint = null) {
    global $db;
    try {
        $ip = $_SERVER['REMOTE_ADDR'] ?? null;
        $stmt = $db->prepare("INSERT INTO accounting_logs (user_id, username, action, endpoint, ip) 
                              VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $username, $action, $endpoint, $ip]);
    } catch (Exception $e) {
        error_log("Accounting log error: " . $e->getMessage());
    }
}

function log_api_request($action, $ip, $params = []) {
    global $db;
    try {
        $stmt = $db->prepare("INSERT INTO accounting_logs (user_id, username, action, endpoint, ip) 
                              VALUES (NULL, NULL, ?, ?, ?)");
        $stmt->execute([
            'api:' . $action,
            json_encode($params, JSON_UNESCAPED_UNICODE),
            $ip
        ]);
    } catch (Exception $e) {
        error_log("API log error: " . $e->getMessage());
    }
}
?>
