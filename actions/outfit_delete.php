<?php
/**
 * Menghapus outfit milik pengguna yang sedang login.
 * Relasi pada outfit_items otomatis ikut terhapus melalui ON DELETE CASCADE.
 */

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../my-outfits.php');
    exit;
}

verify_csrf('../my-outfits.php');

$userId = (int) $_SESSION['user_id'];
$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

if ($id <= 0) {
    $_SESSION['error'] = 'Permintaan hapus outfit tidak valid.';
    header('Location: ../my-outfits.php');
    exit;
}

try {
    $stmtDelete = $pdo->prepare('DELETE FROM outfits WHERE id = :id AND user_id = :user_id');
    $stmtDelete->execute([
        ':id'      => $id,
        ':user_id' => $userId,
    ]);

    if ($stmtDelete->rowCount() === 0) {
        $_SESSION['error'] = 'Outfit tidak ditemukan atau Anda tidak berhak menghapusnya.';
    } else {
        $_SESSION['success'] = 'Outfit berhasil dihapus dari koleksi.';
    }

    header('Location: ../my-outfits.php');
    exit;
} catch (PDOException $e) {
    $_SESSION['error'] = 'Terjadi kesalahan saat menghapus outfit.';
    header('Location: ../my-outfits.php');
    exit;
}
