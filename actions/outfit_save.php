<?php
/**
 * Memproses penyimpanan dan pembaruan kombinasi outfit beserta komponennya.
 */

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../outfit-creator.php');
    exit;
}

verify_csrf('../outfit-creator.php');

$userId = (int) $_SESSION['user_id'];
$outfitId = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$isEdit = $outfitId > 0;
$redirectBack = $isEdit ? "../outfit-creator.php?id={$outfitId}" : '../outfit-creator.php';

$name = trim($_POST['name'] ?? '');
$occasion = trim($_POST['occasion'] ?? '');
$description = trim($_POST['description'] ?? '');

$allowedOccasions = ['Kuliah', 'Hangout', 'Formal', 'Olahraga', 'Sehari-hari'];

// 1. Validasi data utama outfit
if ($name === '' || mb_strlen($name) > 120) {
    $_SESSION['error'] = 'Nama outfit wajib diisi (maksimal 120 karakter).';
    header("Location: {$redirectBack}");
    exit;
}

if (!in_array($occasion, $allowedOccasions, true)) {
    $_SESSION['error'] = 'Kategori acara tidak valid.';
    header("Location: {$redirectBack}");
    exit;
}

$descriptionVal = $description !== '' ? $description : null;

// 2. Kumpulkan komponen pakaian per slot (maks 1 Atasan, 1 Bawahan, 1 Sepatu, multi Aksesori)
$singleSlots = [
    'Atasan'  => isset($_POST['atasan_id']) ? (int) $_POST['atasan_id'] : 0,
    'Bawahan' => isset($_POST['bawahan_id']) ? (int) $_POST['bawahan_id'] : 0,
    'Sepatu'  => isset($_POST['sepatu_id']) ? (int) $_POST['sepatu_id'] : 0,
];

$rawAccessories = $_POST['aksesori_ids'] ?? [];
if (!is_array($rawAccessories)) {
    $_SESSION['error'] = 'Format data aksesori tidak valid.';
    header("Location: {$redirectBack}");
    exit;
}

$selectedItems = []; // ['clothes_id' => int, 'slot_type' => string]
$seenIds = [];

foreach ($singleSlots as $slotType => $clothesId) {
    if ($clothesId > 0) {
        if (isset($seenIds[$clothesId])) {
            $_SESSION['error'] = 'Pakaian yang sama tidak boleh dipilih lebih dari sekali dalam satu outfit.';
            header("Location: {$redirectBack}");
            exit;
        }
        $seenIds[$clothesId] = true;
        $selectedItems[] = [
            'clothes_id' => $clothesId,
            'slot_type'  => $slotType,
        ];
    }
}

foreach ($rawAccessories as $rawAccId) {
    $accId = (int) $rawAccId;
    if ($accId <= 0) {
        continue;
    }
    if (isset($seenIds[$accId])) {
        $_SESSION['error'] = 'Aksesori yang sama tidak boleh dipilih lebih dari sekali dalam satu outfit.';
        header("Location: {$redirectBack}");
        exit;
    }
    $seenIds[$accId] = true;
    $selectedItems[] = [
        'clothes_id' => $accId,
        'slot_type'  => 'Aksesori',
    ];
}

// Minimal satu pakaian harus dipilih
if (empty($selectedItems)) {
    $_SESSION['error'] = 'Pilih minimal satu pakaian untuk menyimpan outfit.';
    header("Location: {$redirectBack}");
    exit;
}

try {
    // 3. Jika mode edit, pastikan outfit milik user yang sedang login
    if ($isEdit) {
        $stmtOwnerOutfit = $pdo->prepare('SELECT id FROM outfits WHERE id = :id AND user_id = :user_id LIMIT 1');
        $stmtOwnerOutfit->execute([
            ':id'      => $outfitId,
            ':user_id' => $userId,
        ]);
        if (!$stmtOwnerOutfit->fetch()) {
            $_SESSION['error'] = 'Outfit tidak ditemukan atau Anda tidak berhak mengubahnya.';
            header('Location: ../outfit-creator.php');
            exit;
        }
    }

    // 4. Verifikasi seluruh clothes_id benar-benar milik user yang login dan kategorinya sesuai slot
    $allIds = array_keys($seenIds);
    $placeholders = implode(',', array_fill(0, count($allIds), '?'));
    $sqlVerify = "SELECT id, category FROM clothes WHERE user_id = ? AND id IN ({$placeholders})";
    $stmtVerify = $pdo->prepare($sqlVerify);
    $stmtVerify->execute(array_merge([$userId], $allIds));

    $ownedClothesMap = [];
    foreach ($stmtVerify->fetchAll() as $row) {
        $ownedClothesMap[(int) $row['id']] = $row['category'];
    }

    if (count($ownedClothesMap) !== count($allIds)) {
        $_SESSION['error'] = 'Terdapat pakaian yang tidak valid atau bukan milik akun Anda.';
        header("Location: {$redirectBack}");
        exit;
    }

    $slotCounts = [
        'Atasan'   => 0,
        'Bawahan'  => 0,
        'Sepatu'   => 0,
        'Aksesori' => 0,
    ];

    foreach ($selectedItems as $item) {
        $cid = $item['clothes_id'];
        $slot = $item['slot_type'];
        if ($ownedClothesMap[$cid] !== $slot) {
            $_SESSION['error'] = "Kategori pakaian tidak sesuai dengan slot {$slot}.";
            header("Location: {$redirectBack}");
            exit;
        }
        $slotCounts[$slot]++;
    }

    if ($slotCounts['Atasan'] > 1 || $slotCounts['Bawahan'] > 1 || $slotCounts['Sepatu'] > 1) {
        $_SESSION['error'] = 'Setiap outfit maksimal hanya boleh memiliki 1 Atasan, 1 Bawahan, dan 1 Sepatu.';
        header("Location: {$redirectBack}");
        exit;
    }

    // 5. Simpan ke tabel outfits dan outfit_items menggunakan transaksi database
    $pdo->beginTransaction();

    if ($isEdit) {
        $stmtUpdate = $pdo->prepare(
            'UPDATE outfits
             SET name = :name, occasion = :occasion, description = :description
             WHERE id = :id AND user_id = :user_id'
        );
        $stmtUpdate->execute([
            ':name'        => $name,
            ':occasion'    => $occasion,
            ':description' => $descriptionVal,
            ':id'          => $outfitId,
            ':user_id'     => $userId,
        ]);

        $stmtDeleteItems = $pdo->prepare('DELETE FROM outfit_items WHERE outfit_id = :outfit_id');
        $stmtDeleteItems->execute([':outfit_id' => $outfitId]);
        $targetOutfitId = $outfitId;
    } else {
        $stmtInsertOutfit = $pdo->prepare(
            'INSERT INTO outfits (user_id, name, occasion, description)
             VALUES (:user_id, :name, :occasion, :description)'
        );
        $stmtInsertOutfit->execute([
            ':user_id'     => $userId,
            ':name'        => $name,
            ':occasion'    => $occasion,
            ':description' => $descriptionVal,
        ]);
        $targetOutfitId = (int) $pdo->lastInsertId();
    }

    $stmtInsertItem = $pdo->prepare(
        'INSERT INTO outfit_items (outfit_id, clothes_id, slot_type)
         VALUES (:outfit_id, :clothes_id, :slot_type)'
    );

    foreach ($selectedItems as $item) {
        $stmtInsertItem->execute([
            ':outfit_id'  => $targetOutfitId,
            ':clothes_id' => $item['clothes_id'],
            ':slot_type'  => $item['slot_type'],
        ]);
    }

    $pdo->commit();

    $_SESSION['success'] = $isEdit ? 'Kombinasi outfit berhasil diperbarui.' : 'Kombinasi outfit berhasil disimpan!';
    header('Location: ../my-outfits.php');
    exit;
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $_SESSION['error'] = 'Gagal menyimpan kombinasi outfit ke database. Silakan coba lagi.';
    header("Location: {$redirectBack}");
    exit;
}
