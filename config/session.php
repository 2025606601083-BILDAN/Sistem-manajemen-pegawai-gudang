<?php
session_start();
function cekLogin() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . BASE_URL . 'login.php');
        exit;
    }
}
function cekRole($roles = []) {
    if (!in_array($_SESSION['role'], $roles)) {
        header('Location: ' . BASE_URL . 'dashboard.php?error=akses_ditolak');
        exit;
    }
}
function getUserSesi() {
    return [
        'id'           => $_SESSION['user_id'] ?? null,
        'username'     => $_SESSION['username'] ?? '',
        'nama'         => $_SESSION['nama'] ?? '',
        'role'         => $_SESSION['role'] ?? '',
        'foto'         => $_SESSION['foto'] ?? 'assets/img/default-avatar.png',
    ];
}
function isAdmin() {
    return in_array($_SESSION['role'] ?? '', ['superadmin', 'admin']);
}
function isSuperAdmin() {
    return ($_SESSION['role'] ?? '') === 'superadmin';
}