<?php
require_once 'includes/auth_check.php';
require_once 'includes/csrf.php';
require_once 'config/database.php';

$userId = (int) $_SESSION['user_id'];
$activePage = 'wardrobe';

$editId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$isEdit = $editId > 0;

$clothes = [
    'id'           => 0,
    'name'         => '',
    'category'     => 'Atasan',
    'sub_category' => 'Atasan',
    'color_hex'    => '#F3EDE2',
    'color_name'   => '',
    'notes'        => '',
    'image_path'   => '',
];

if ($isEdit) {
    $stmt = $pdo->prepare('SELECT * FROM clothes WHERE id = :id AND user_id = :user_id LIMIT 1');
    $stmt->execute([
        ':id'      => $editId,
        ':user_id' => $userId,
    ]);
    $found = $stmt->fetch();

    if (!$found) {
        $_SESSION['error'] = 'Pakaian tidak ditemukan atau Anda tidak memiliki akses.';
        header('Location: wardrobe.php');
        exit;
    }
    $clothes = $found;
}

$error = $_SESSION['error'] ?? null;
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $isEdit ? 'Ubah Pakaian' : 'Tambah Pakaian Baru' ?> — OutfitMaker</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/app.css">
</head>
<body>

  <?php require_once 'includes/navbar_app.php'; ?>

  <main class="main-content wardrobe-form-main">
    <div class="container">
      <a href="wardrobe.php" class="back-link editorial-back-link">&larr; Kembali ke Lemari Pakaian</a>

      <div class="page-header wardrobe-form-header">
        <div>
          <h1><?= $isEdit ? 'Ubah Detail Pakaian' : 'Tambah Pakaian Baru' ?></h1>
          <p class="page-header-subtitle">Unggah foto dan lengkapi detail busana untuk menambah koleksi lemari digitalmu</p>
        </div>
      </div>

      <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form action="actions/clothes_save.php" method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int) $clothes['id'] ?>">
        <input type="hidden" name="sub_category" id="sub_category_hidden" value="<?= htmlspecialchars($clothes['sub_category'] !== '' ? $clothes['sub_category'] : $clothes['category']) ?>">
        <input type="hidden" id="hasExistingPhoto" value="<?= $clothes['image_path'] !== '' ? '1' : '0' ?>">

        <div class="form-two-col editorial-form-grid">
          <!-- Kolom Kiri: Foto Pakaian -->
          <section class="card photo-panel editorial-panel">
            <div class="panel-heading editorial-panel-heading">
              <span class="editorial-panel-title">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"/>
                  <circle cx="12" cy="13" r="3"/>
                </svg>
                Potret Busana
              </span>
              <span class="editorial-panel-tag">Pratinjau Studio</span>
            </div>

            <div class="photo-preview-box editorial-photo-box">
              <?php if ($clothes['image_path'] !== ''): ?>
                <img
                  id="photoPreview"
                  src="<?= htmlspecialchars($clothes['image_path']) ?>"
                  data-original-src="<?= htmlspecialchars($clothes['image_path']) ?>"
                  alt="Preview Pakaian"
                >
                <div id="photoPlaceholder" class="photo-placeholder" style="display: none;">
                  <strong>Pilih Foto Pakaian</strong>
                  <span>Format JPG, JPEG, PNG, atau WEBP (maks. 2 MB)</span>
                </div>
              <?php else: ?>
                <img id="photoPreview" src="" alt="Preview Pakaian" style="display: none;">
                <div id="photoPlaceholder" class="photo-placeholder">
                  <strong>Pilih Foto Pakaian</strong>
                  <span>Format JPG, JPEG, PNG, atau WEBP (maks. 2 MB)</span>
                </div>
              <?php endif; ?>
            </div>

            <input
              type="file"
              id="photoInput"
              name="image"
              accept="image/jpeg,image/png,image/webp"
              style="display: none;"
              <?= $isEdit ? '' : 'required' ?>
            >

            <div class="photo-actions editorial-photo-actions">
              <button type="button" class="btn btn-card-action" id="choosePhotoBtn">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>
                  <path d="M3 3v5h5"/>
                  <path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/>
                  <path d="M16 16h5v5"/>
                </svg>
                <?= $isEdit ? 'Ganti Foto' : 'Pilih Foto' ?>
              </button>
              <button type="button" class="btn btn-card-action btn-photo-danger" id="removePhotoBtn">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M3 6h18"/>
                  <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
                  <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                </svg>
                Hapus Foto
              </button>
            </div>
          </section>

          <!-- Kolom Kanan: Detail Atribut -->
          <section class="card detail-panel editorial-panel">
            <div class="panel-heading editorial-panel-heading">
              <span class="editorial-panel-title">
                <span class="editorial-heading-dot" aria-hidden="true"></span>
                Detail Atribut Pakaian
              </span>
              <span class="editorial-required-badge">* Wajib Diisi</span>
            </div>

            <div class="form-group editorial-form-group">
              <label for="name" class="editorial-label">
                <span>Nama Pakaian</span>
                <span class="required">*</span>
              </label>
              <input
                type="text"
                id="name"
                name="name"
                class="form-control editorial-input"
                placeholder="cth. Linen Relaxed Shirt"
                value="<?= htmlspecialchars($clothes['name']) ?>"
                required
              >
              <div class="form-hint">Beri nama khas agar mudah dicari saat menyusun outfit canvas.</div>
            </div>

            <div class="form-group editorial-form-group">
              <div class="editorial-label">
                <span>Kategori Utama</span>
                <span class="required">*</span>
              </div>
              <div class="editorial-category-grid">
                <?php foreach (['Atasan', 'Bawahan', 'Sepatu', 'Aksesori'] as $cat): ?>
                  <label class="editorial-cat-option">
                    <input
                      type="radio"
                      name="category"
                      value="<?= $cat ?>"
                      <?= $clothes['category'] === $cat ? 'checked' : '' ?>
                      required
                    >
                    <span><?= $cat ?></span>
                  </label>
                <?php endforeach; ?>
              </div>
            </div>

            <div class="form-group editorial-form-group">
              <label for="color_name" class="editorial-label editorial-label-inline">
                <span>Warna Dominan <span class="required">*</span></span>
              </label>

              <div class="manual-color-row">
                <label class="manual-color-picker-btn" for="colorPickerInput">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="13.5" cy="6.5" r=".5" fill="currentColor"/>
                    <circle cx="17.5" cy="10.5" r=".5" fill="currentColor"/>
                    <circle cx="8.5" cy="7.5" r=".5" fill="currentColor"/>
                    <circle cx="6.5" cy="12.5" r=".5" fill="currentColor"/>
                    <path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z"/>
                  </svg>
                  <span>Pilih Manual</span>
                  <span class="manual-color-dot" id="manualColorDot" style="background-color: <?= htmlspecialchars($clothes['color_hex']) ?>;"></span>
                  <input
                    type="color"
                    id="colorPickerInput"
                    class="manual-color-native"
                    value="<?= htmlspecialchars($clothes['color_hex']) ?>"
                    aria-label="Pilih warna dominan secara manual"
                  >
                </label>

                <div class="manual-hex-box">
                  <span class="manual-hex-prefix">HEX</span>
                  <input
                    type="text"
                    id="color_hex"
                    name="color_hex"
                    class="manual-hex-input"
                    value="<?= htmlspecialchars(strtoupper($clothes['color_hex'])) ?>"
                    pattern="^#[0-9A-Fa-f]{6}$"
                    maxlength="7"
                    required
                  >
                </div>
              </div>

              <input
                type="text"
                id="color_name"
                name="color_name"
                class="form-control editorial-input"
                placeholder="cth. Sand Oatmeal"
                value="<?= htmlspecialchars($clothes['color_name']) ?>"
                required
              >
            </div>

            <div class="form-group editorial-form-group">
              <label for="notes" class="editorial-label">
                <span>Deskripsi</span>
              </label>
              <textarea
                id="notes"
                name="notes"
                class="form-control editorial-input"
                rows="3"
                placeholder="Potongan santai dengan kerah Cuban. Cocok dipadukan dengan celana chino beige atau celana pendek linen saat liburan santai."
              ><?= htmlspecialchars($clothes['notes'] ?? '') ?></textarea>
            </div>

            <div class="form-submit-row editorial-submit-row">
              <a href="wardrobe.php" class="btn btn-form-cancel">Batal</a>
              <button type="submit" class="btn btn-primary">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <polyline points="20 6 9 17 4 12"/>
                </svg>
                <?= $isEdit ? 'Simpan Perubahan' : 'Simpan Pakaian ke Lemari' ?>
              </button>
            </div>
          </section>
        </div>
      </form>
    </div>
  </main>

  <?php require_once 'includes/footer.php'; ?>

  <script src="assets/js/main.js"></script>
  <script src="assets/js/wardrobe.js"></script>
</body>
</html>
