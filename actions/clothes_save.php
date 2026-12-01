<?php
/**
 * Memproses tambah dan edit pakaian milik pengguna.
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
$isEdit = $id > 0;

$redirectBack = $isEdit ? "../wardrobe-form.php?id={$id}" : '../wardrobe-form.php';

// Ambil dan bersihkan input
$name = trim($_POST['name'] ?? '');
$category = trim($_POST['category'] ?? '');
$subCategory = trim($_POST['sub_category'] ?? '');
$colorHex = trim($_POST['color_hex'] ?? '');
$colorName = trim($_POST['color_name'] ?? '');
$notes = trim($_POST['notes'] ?? '');

$allowedCategories = ['Atasan', 'Bawahan', 'Sepatu', 'Aksesori'];

// Validasi atribut wajib
if ($name === '' || $category === '' || $subCategory === '' || $colorHex === '' || $colorName === '') {
    $_SESSION['error'] = 'Nama pakaian, kategori, sub-kategori, dan warna dominan wajib diisi.';
    header("Location: {$redirectBack}");
    exit;
}

if (!in_array($category, $allowedCategories, true)) {
    $_SESSION['error'] = 'Kategori utama tidak valid.';
    header("Location: {$redirectBack}");
    exit;
}

if (!preg_match('/^#[0-9A-Fa-f]{6}$/', $colorHex)) {
    $_SESSION['error'] = 'Kode warna tidak valid.';
    header("Location: {$redirectBack}");
    exit;
}

$notesVal = $notes !== '' ? $notes : null;

// Jika mode edit, pastikan pakaian milik user yang login
$existingImagePath = '';
if ($isEdit) {
    $stmtOwner = $pdo->prepare('SELECT id, image_path FROM clothes WHERE id = :id AND user_id = :user_id LIMIT 1');
    $stmtOwner->execute([
        ':id'      => $id,
        ':user_id' => $userId,
    ]);
    $existing = $stmtOwner->fetch();

    if (!$existing) {
        $_SESSION['error'] = 'Pakaian tidak ditemukan atau Anda tidak berhak mengubahnya.';
        header('Location: ../wardrobe.php');
        exit;
    }
    $existingImagePath = $existing['image_path'];
}

// Penanganan upload gambar
$hasNewUpload = isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE;
$newRelativePath = '';
$newFullPath = '';

if (!$isEdit && !$hasNewUpload) {
    $_SESSION['error'] = 'Foto pakaian wajib diunggah.';
    header("Location: {$redirectBack}");
    exit;
}

if ($hasNewUpload) {
    $file = $_FILES['image'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $_SESSION['error'] = 'Terjadi kesalahan saat mengunggah foto. Silakan coba lagi.';
        header("Location: {$redirectBack}");
        exit;
    }

    // Batas ukuran maksimal 2 MB
    if ($file['size'] > 2 * 1024 * 1024) {
        $_SESSION['error'] = 'Ukuran foto maksimal 2 MB.';
        header("Location: {$redirectBack}");
        exit;
    }

    // Validasi ekstensi
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($ext, $allowedExtensions, true)) {
        $_SESSION['error'] = 'Format foto hanya boleh JPG, JPEG, PNG, atau WEBP.';
        header("Location: {$redirectBack}");
        exit;
    }

    // Validasi MIME type asli & isi file gambar
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    $allowedMimeTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    if (!array_key_exists($mimeType, $allowedMimeTypes) || @getimagesize($file['tmp_name']) === false) {
        $_SESSION['error'] = 'File yang diunggah bukan gambar yang valid.';
        header("Location: {$redirectBack}");
        exit;
    }

    $uploadDir = __DIR__ . '/../uploads/clothes';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $randomName = bin2hex(random_bytes(16)) . '.' . $allowedMimeTypes[$mimeType];
    $newRelativePath = 'uploads/clothes/' . $randomName;
    $newFullPath = $uploadDir . '/' . $randomName;

    if (!move_uploaded_file($file['tmp_name'], $newFullPath)) {
        $_SESSION['error'] = 'Gagal menyimpan file foto ke server.';
        header("Location: {$redirectBack}");
        exit;
    }
}

$finalImagePath = $hasNewUpload ? $newRelativePath : $existingImagePath;

try {
    if ($isEdit) {
        $stmtSave = $pdo->prepare(
            'UPDATE clothes
             SET name = :name,
                 category = :category,
                 sub_category = :sub_category,
                 color_hex = :color_hex,
                 color_name = :color_name,
                 notes = :notes,
                 image_path = :image_path
             WHERE id = :id AND user_id = :user_id'
        );
        $stmtSave->execute([
            ':name'         => $name,
            ':category'     => $category,
            ':sub_category' => $subCategory,
            ':color_hex'    => $colorHex,
            ':color_name'   => $colorName,
            ':notes'        => $notesVal,
            ':image_path'   => $finalImagePath,
            ':id'           => $id,
            ':user_id'      => $userId,
        ]);

        // Hapus foto lama hanya setelah update DB berhasil dan ada foto baru
        if ($hasNewUpload && $existingImagePath !== '') {
            $oldFullPath = __DIR__ . '/../' . $existingImagePath;
            if (is_file($oldFullPath)) {
                @unlink($oldFullPath);
            }
        }

        $_SESSION['success'] = 'Detail pakaian berhasil diperbarui.';
    } else {
        $stmtSave = $pdo->prepare(
            'INSERT INTO clothes (user_id, name, category, sub_category, color_hex, color_name, notes, image_path)
             VALUES (:user_id, :name, :category, :sub_category, :color_hex, :color_name, :notes, :image_path)'
        );
        $stmtSave->execute([
            ':user_id'      => $userId,
            ':name'         => $name,
            ':category'     => $category,
            ':sub_category' => $subCategory,
            ':color_hex'    => $colorHex,
            ':color_name'   => $colorName,
            ':notes'        => $notesVal,
            ':image_path'   => $finalImagePath,
        ]);

        $_SESSION['success'] = 'Pakaian baru berhasil ditambahkan ke lemari.';
    }

    header('Location: ../wardrobe.php');
    exit;
} catch (PDOException $e) {
    // Jika DB gagal, hapus file baru yang sudah terlanjur diupload agar tidak menjadi file yatim
    if ($hasNewUpload && $newFullPath !== '' && is_file($newFullPath)) {
        @unlink($newFullPath);
    }

    $_SESSION['error'] = 'Gagal menyimpan data pakaian ke database.';
    header("Location: {$redirectBack}");
    exit;
}
