<?php
require_once __DIR__ . '/auth.php';

function requireRole($allowedRoles) {
    requireLogin();
    if (!in_array($_SESSION['role'], (array)$allowedRoles, true)) {
        // Do not disclose restricted routes to signed-in users.
        header('Location: card-list.php');
        exit;
    }
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'Admin';
}

function isCustomer() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'Customer';
}
?>
