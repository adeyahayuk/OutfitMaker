<?php
/**
 * Memproses login instan menggunakan akun demo (demo@gmail.com).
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

$demoEmail = 'demo@gmail.com';
$demoPassword = 'demo1234';

try {
    $stmt = $pdo->prepare('SELECT id, name, password FROM users WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => $demoEmail]);
    $user = $stmt->fetch();

    if (!$user) {
        $hashed = password_hash($demoPassword, PASSWORD_DEFAULT);
        $stmtInsert = $pdo->prepare('INSERT INTO users (name, email, password) VALUES (:name, :email, :password)');
        $stmtInsert->execute([
            ':name'     => 'Akun Demo',
            ':email'    => $demoEmail,
            ':password' => $hashed,
        ]);

        $user = [
            'id'       => (int) $pdo->lastInsertId(),
            'name'     => 'Akun Demo',
            'password' => $hashed,
        ];
    } elseif (!password_verify($demoPassword, $user['password'])) {
        $_SESSION['error'] = 'Kredensial akun demo tidak sesuai.';
        header('Location: ../login.php');
        exit;
    }

    session_regenerate_id(true);

    unset($_SESSION['old_email'], $_SESSION['old_register']);
    $_SESSION['logged_in'] = true;
    $_SESSION['user_id']   = (int) $user['id'];
    $_SESSION['user_name'] = $user['name'];

    header('Location: ../dashboard.php');
    exit;
} catch (PDOException $e) {
    $_SESSION['error'] = 'Gagal masuk dengan akun demo. Silakan coba lagi.';
    header('Location: ../login.php');
    exit;
}
