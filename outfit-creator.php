<?php
require_once 'includes/auth_check.php';
require_once 'includes/csrf.php';
require_once 'config/database.php';

$userId = (int) $_SESSION['user_id'];
$activePage = 'creator';

$allowedOccasions = ['Kuliah', 'Hangout', 'Formal', 'Olahraga', 'Sehari-hari'];

// Cek apakah sedang mode edit (?id=...)
$editId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$isEdit = $editId > 0;

$outfitData = [
    'id'          => 0,
    'name'        => '',
    'occasion'    => 'Formal',
    'description' => '',
];

$initialSlots = [
    'Atasan'   => null,
    'Bawahan'  => null,
    'Sepatu'   => null,
    'Aksesori' => [],
];

if ($isEdit) {
    $stmtOutfit = $pdo->prepare('SELECT id, name, occasion, description FROM outfits WHERE id = :id AND user_id = :user_id LIMIT 1');
    $stmtOutfit->execute([
        ':id'      => $editId,
        ':user_id' => $userId,
    ]);
    $foundOutfit = $stmtOutfit->fetch();

    if (!$foundOutfit) {
        $_SESSION['error'] = 'Outfit tidak ditemukan atau Anda tidak memiliki akses.';
        header('Location: outfit-creator.php');
        exit;
    }

    $outfitData = $foundOutfit;

    $stmtItems = $pdo->prepare(
        'SELECT oi.slot_type, c.id, c.name, c.category, c.sub_category, c.color_hex, c.color_name, c.image_path
         FROM outfit_items oi
         INNER JOIN clothes c ON c.id = oi.clothes_id
         WHERE oi.outfit_id = :outfit_id AND c.user_id = :user_id'
    );
    $stmtItems->execute([
        ':outfit_id' => $editId,
        ':user_id'   => $userId,
    ]);

    foreach ($stmtItems->fetchAll() as $row) {
        $slot = $row['slot_type'];
        if ($slot === 'Aksesori') {
            $initialSlots['Aksesori'][] = (int) $row['id'];
        } elseif (in_array($slot, ['Atasan', 'Bawahan', 'Sepatu'], true)) {
            $initialSlots[$slot] = (int) $row['id'];
        }
    }
}

// Ambil seluruh pakaian milik user untuk modal pemilihan
$stmtClothes = $pdo->prepare(
    'SELECT id, name, category, sub_category, color_hex, color_name, image_path
     FROM clothes
     WHERE user_id = :user_id
     ORDER BY created_at DESC'
);
$stmtClothes->execute([':user_id' => $userId]);
$userClothes = $stmtClothes->fetchAll();

$error = $_SESSION['error'] ?? null;
$success = $_SESSION['success'] ?? null;
unset($_SESSION['error'], $_SESSION['success']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $isEdit ? 'Ubah Kombinasi Outfit' : 'Outfit Creator' ?> — OutfitMaker</title>
  <link rel="stylesheet" href="assets/css/style.css?v=2">
  <link rel="stylesheet" href="assets/css/app.css?v=2">
</head>
<body>

  <?php require_once 'includes/navbar_app.php'; ?>

  <main class="main-content creator-main">
    <div class="container">
      <div class="page-header creator-page-header">
        <div>
          <h1><?= $isEdit ? 'Ubah Kombinasi Outfit' : 'Buat Kombinasi Outfit' ?></h1>
          <p class="page-header-subtitle">Rancang, padukan busana dari lemari digitalmu, dan tentukan penampilan terbaik untuk setiap momen istimewa.</p>
        </div>
      </div>

      <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
      <?php endif; ?>
      <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <div class="creator-layout">
        <!-- Kolom Kiri: Konfigurasi Busana -->
        <section class="card creator-panel editorial-panel">
          <div class="panel-heading editorial-panel-heading">
            <span class="editorial-panel-title">
              <span class="editorial-heading-dot" aria-hidden="true"></span>
              Konfigurasi Busana
            </span>
          </div>

          <form id="outfitCreatorForm" action="actions/outfit_save.php" method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) $outfitData['id'] ?>">
            <div id="hiddenSlotInputs"></div>

            <div class="form-group editorial-form-group">
              <label for="outfitName" class="editorial-label">
                <span>Nama Outfit <span class="required">*</span></span>
                <span class="editorial-label-note">wajib diisi</span>
              </label>
              <div class="editorial-input-icon-wrap">
                <input
                  type="text"
                  id="outfitName"
                  name="name"
                  class="form-control editorial-input"
                  placeholder="cth. Semi-Formal Friday Meeting"
                  value="<?= htmlspecialchars($outfitData['name']) ?>"
                  required
                >
                <span class="editorial-input-trailing-icon" aria-hidden="true">
                  <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/>
                  </svg>
                </span>
              </div>
            </div>

            <div class="form-group editorial-form-group">
              <label for="outfitOccasion" class="editorial-label">
                <span>Acara / Kategori <span class="required">*</span></span>
              </label>
              <select id="outfitOccasion" name="occasion" class="form-control editorial-input" required>
                <?php foreach ($allowedOccasions as $occ): ?>
                  <option value="<?= $occ ?>" <?= $outfitData['occasion'] === $occ ? 'selected' : '' ?>>
                    <?= $occ ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="form-group editorial-form-group">
              <label for="outfitDescription" class="editorial-label">
                <span>Deskripsi / Catatan Gaya</span>
                <span class="editorial-label-note">opsional</span>
              </label>
              <textarea
                id="outfitDescription"
                name="description"
                class="form-control editorial-input"
                rows="3"
                placeholder="Kombinasi earthy tone linen dengan pleated charcoal trouser, aksen kulit kontras untuk pertemuan santai namun berwibawa."
              ><?= htmlspecialchars($outfitData['description'] ?? '') ?></textarea>
            </div>

            <div class="slot-section-header editorial-slot-header">
              <span>Slot Pakaian Terpilih</span>
              <a href="wardrobe.php">Katalog Lemari</a>
            </div>

            <div class="slot-list" id="slotListContainer">
              <!-- Diisi oleh outfit-creator.js -->
            </div>

            <div class="creator-submit-row editorial-creator-submit">
              <button type="submit" class="btn btn-primary">
                <?= $isEdit ? 'Simpan Perubahan' : 'Simpan Outfit ke Koleksi' ?>
              </button>
              <button type="button" id="resetOutfitBtn" class="btn btn-form-cancel">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>
                  <path d="M3 3v5h5"/>
                </svg>
                Reset
              </button>
            </div>
            <p class="creator-hint">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10"/>
                <path d="M12 16v-4"/>
                <path d="M12 8h.01"/>
              </svg>
              Outfit yang disimpan akan langsung terarsip di galeri My Outfits.
            </p>
          </form>
        </section>

        <!-- Kolom Kanan: Pratinjau Komposisi Outfit -->
        <section class="card creator-panel editorial-panel">
          <div class="preview-header editorial-preview-header">
            <span class="editorial-panel-title">
              Pratinjau Komposisi Outfit
              <span class="editorial-heading-dot" aria-hidden="true"></span>
            </span>
            <div class="preview-badges">
              <span class="editorial-preview-badge" id="previewOccasionBadge">Acara: <?= htmlspecialchars($outfitData['occasion']) ?></span>
              <span class="editorial-preview-badge-dark" id="previewCountBadge">&#10003; 0 Item Terpilih</span>
            </div>
          </div>

          <div class="flatlay-canvas" id="flatlayCanvas">
            <!-- Diisi oleh outfit-creator.js -->
          </div>
        </section>
      </div>
    </div>
  </main>

  <!-- Modal Pilih Pakaian -->
  <div class="modal-overlay" id="selectClothesModal" role="dialog" aria-modal="true" aria-labelledby="pickerModalTitle">
    <div class="modal-box picker-modal-box">
      <div class="picker-modal-header">
        <div>
          <div class="picker-modal-title-row">
            <h2 id="pickerModalTitle">Pilih Pakaian untuk Outfit</h2>
            <span class="picker-count-badge" id="pickerCountBadge">0 Pilihan</span>
          </div>
          <p id="pickerModalSubtitle" class="picker-modal-subtitle"></p>
        </div>
        <button type="button" class="picker-close-btn" id="closePickerModal" aria-label="Tutup modal">&times;</button>
      </div>

      <div class="picker-modal-body">
        <div class="picker-search-bar">
          <div class="search-form picker-search-form">
            <span class="search-icon" aria-hidden="true">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"/>
                <path d="m21 21-4.3-4.3"/>
              </svg>
            </span>
            <input type="text" id="pickerSearchInput" class="search-input" placeholder="Cari pakaian...">
          </div>
        </div>

        <div id="pickerItemsContainer"></div>
      </div>

      <div class="picker-modal-footer">
        <a href="wardrobe-form.php" class="picker-add-link">
          + Tambah Pakaian Baru ke Lemari
        </a>
        <div class="picker-footer-actions">
          <button type="button" class="btn btn-form-cancel" id="cancelPickerModal">Batal</button>
          <button type="button" class="btn btn-primary" id="confirmPickerModal">Konfirmasi Pilihan</button>
        </div>
      </div>
    </div>
  </div>

  <?php require_once 'includes/footer.php'; ?>

  <script>
    window.OUTFIT_CREATOR_DATA = {
      clothes: <?= json_encode($userClothes, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
      initialSlots: <?= json_encode($initialSlots, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>
    };
  </script>
  <script src="assets/js/main.js?v=2"></script>
  <script src="assets/js/outfit-creator.js?v=3"></script>
</body>
</html>
