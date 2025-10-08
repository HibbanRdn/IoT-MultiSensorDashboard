<?php
// auth_check.php
session_start();

function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

function require_role($roles = []) {
    require_login();
    if (!in_array($_SESSION['role'], (array)$roles)) {
        // log unauthorized attempt
        require_once 'accounting_helper.php';
        log_accounting($_SESSION['user_id'] ?? null, $_SESSION['username'] ?? null, 'unauthorized_access', $_SERVER['REQUEST_URI']);
        http_response_code(403);
        echo "403 Forbidden - Anda tidak memiliki hak akses.";
        exit;
    }
}
