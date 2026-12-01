<?php
/**
 * Pelindung halaman internal (hanya untuk user yang sudah login).
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = 'Silakan login terlebih dahulu untuk mengakses halaman tersebut.';
    $inActions = basename(dirname($_SERVER['SCRIPT_NAME'])) === 'actions';
    header('Location: ' . ($inActions ? '../login.php' : 'login.php'));
    exit;
}
