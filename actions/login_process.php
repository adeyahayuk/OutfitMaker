<?php
/**
 * Memproses login pengguna.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../login.php');
    exit;
}

require_once __DIR__ . '/../includes/csrf.php';
verify_csrf('../login.php');
require_once __DIR__ . '/../config/database.php';

$email = trim(strtolower($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';

$_SESSION['old_email'] = $email;

// Validasi backend
if ($email === '' || $password === '') {
    $_SESSION['error'] = 'Email dan password wajib diisi.';
    header('Location: ../login.php');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error'] = 'Format email tidak valid.';
    header('Location: ../login.php');
    exit;
}

try {
    $stmt = $pdo->prepare('SELECT id, name, password FROM users WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        $_SESSION['error'] = 'Email atau password salah.';
        header('Location: ../login.php');
        exit;
    }

    // Regenerasi ID session untuk mencegah session fixation
    session_regenerate_id(true);

    unset($_SESSION['old_email']);
    $_SESSION['logged_in'] = true;
    $_SESSION['user_id']   = (int) $user['id'];
    $_SESSION['user_name'] = $user['name'];

    header('Location: ../dashboard.php');
    exit;
} catch (PDOException $e) {
    $_SESSION['error'] = 'Terjadi kesalahan saat memproses login. Silakan coba lagi.';
    header('Location: ../login.php');
    exit;
}
