<?php
require_once __DIR__ . '/auth.php';

function requireRole($allowedRoles) {
    requireLogin();
    if (!in_array($_SESSION['role'], (array)$allowedRoles, true)) {
        http_response_code(403);
        exit('You are not authorized to access this page.');
    }
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'Admin';
}

function isCustomer() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'Customer';
}
?>
