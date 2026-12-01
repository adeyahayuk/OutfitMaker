<?php
/**
 * Helper CSRF Protection sederhana untuk seluruh form & action POST.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
}

function verify_csrf(string $redirectUrl = '../index.php'): void
{
    $sessionToken = $_SESSION['csrf_token'] ?? '';
    $postToken = $_POST['csrf_token'] ?? '';

    if ($sessionToken === '' || !is_string($postToken) || !hash_equals($sessionToken, $postToken)) {
        $_SESSION['error'] = 'Sesi formulir tidak valid atau kedaluwarsa. Silakan coba lagi.';
        header("Location: {$redirectUrl}");
        exit;
    }
}
