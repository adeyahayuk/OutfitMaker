<?php
/**
 * Menghapus pakaian milik pengguna beserta relasinya di outfit_items.
 */

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../wardrobe.php');
    exit;
}

verify_csrf('../wardrobe.php');

$userId = (int) $_SESSION['user_id'];
$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

if ($id <= 0) {
    $_SESSION['error'] = 'Permintaan hapus tidak valid.';
    header('Location: ../wardrobe.php');
    exit;
}

try {
    // Pastikan pakaian benar-benar milik user yang sedang login
    $stmtCheck = $pdo->prepare('SELECT id, image_path FROM clothes WHERE id = :id AND user_id = :user_id LIMIT 1');
    $stmtCheck->execute([
        ':id'      => $id,
        ':user_id' => $userId,
    ]);
    $clothes = $stmtCheck->fetch();

    if (!$clothes) {
        $_SESSION['error'] = 'Pakaian tidak ditemukan atau Anda tidak berhak menghapusnya.';
        header('Location: ../wardrobe.php');
        exit;
    }

    // Hapus data di database terlebih dahulu (ON DELETE CASCADE akan menghapus relasi di outfit_items)
    $stmtDelete = $pdo->prepare('DELETE FROM clothes WHERE id = :id AND user_id = :user_id');
    $stmtDelete->execute([
        ':id'      => $id,
        ':user_id' => $userId,
    ]);

    // Hapus file foto hanya setelah penghapusan DB berhasil
    if ($stmtDelete->rowCount() > 0 && !empty($clothes['image_path'])) {
        $fullPath = __DIR__ . '/../' . $clothes['image_path'];
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }

    $_SESSION['success'] = 'Pakaian berhasil dihapus dari lemari.';
    header('Location: ../wardrobe.php');
    exit;
} catch (PDOException $e) {
    $_SESSION['error'] = 'Terjadi kesalahan saat menghapus pakaian.';
    header('Location: ../wardrobe.php');
    exit;
}
