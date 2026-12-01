<?php
/**
 * Memproses pendaftaran akun baru.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../register.php');
    exit;
}

require_once __DIR__ . '/../includes/csrf.php';
verify_csrf('../register.php');
require_once __DIR__ . '/../config/database.php';

$name = trim($_POST['name'] ?? '');
$email = trim(strtolower($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';
$agreeTerms = $_POST['agree_terms'] ?? '';

$_SESSION['old_register'] = [
    'name'  => $name,
    'email' => $email,
];

// Validasi backend
if ($name === '' || $email === '' || $password === '' || $confirmPassword === '') {
    $_SESSION['error'] = 'Semua kolom wajib diisi.';
    header('Location: ../register.php');
    exit;
}

if (mb_strlen($name) > 100) {
    $_SESSION['error'] = 'Nama lengkap maksimal 100 karakter.';
    header('Location: ../register.php');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error'] = 'Format email tidak valid.';
    header('Location: ../register.php');
    exit;
}

if (strlen($password) < 8) {
    $_SESSION['error'] = 'Password minimal harus 8 karakter.';
    header('Location: ../register.php');
    exit;
}

if ($password !== $confirmPassword) {
    $_SESSION['error'] = 'Konfirmasi password tidak cocok.';
    header('Location: ../register.php');
    exit;
}

if ($agreeTerms !== '1') {
    $_SESSION['error'] = 'Anda harus menyetujui ketentuan penggunaan terlebih dahulu.';
    header('Location: ../register.php');
    exit;
}

try {
    // Cek apakah email sudah terdaftar
    $stmtCheck = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
    $stmtCheck->execute([':email' => $email]);

    if ($stmtCheck->fetch()) {
        $_SESSION['error'] = 'Email sudah terdaftar. Silakan gunakan email lain atau masuk.';
        header('Location: ../register.php');
        exit;
    }

    // Simpan user baru dengan password terenkripsi
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $stmtInsert = $pdo->prepare(
        'INSERT INTO users (name, email, password) VALUES (:name, :email, :password)'
    );
    $stmtInsert->execute([
        ':name'     => $name,
        ':email'    => $email,
        ':password' => $hashedPassword,
    ]);

    unset($_SESSION['old_register']);
    $_SESSION['success'] = 'Akun berhasil dibuat! Silakan masuk menggunakan email dan password Anda.';
    header('Location: ../login.php');
    exit;
} catch (PDOException $e) {
    $_SESSION['error'] = 'Terjadi kesalahan saat mendaftarkan akun. Silakan coba lagi.';
    header('Location: ../register.php');
    exit;
}
