<?php
require_once 'config/database.php';
require_once 'config/session.php';
if (isset($_SESSION['user_id'])) {
    logAktivitas($pdo, $_SESSION['user_id'], 'Logout', 'User keluar dari sistem');
}
session_destroy();
header('Location: login.php');
exit;
