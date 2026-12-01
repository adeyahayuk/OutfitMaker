<?php
require_once 'includes/auth_check.php';
require_once 'includes/csrf.php';
require_once 'config/database.php';

$userId = (int) $_SESSION['user_id'];
$activePage = 'wardrobe';

$allowedCategories = ['Semua', 'Atasan', 'Bawahan', 'Sepatu', 'Aksesori'];
$categoryFilter = $_GET['category'] ?? 'Semua';
if (!in_array($categoryFilter, $allowedCategories, true)) {
    $categoryFilter = 'Semua';
}

$searchQuery = trim($_GET['q'] ?? '');

// Hitung total pakaian user
$stmtTotal = $pdo->prepare('SELECT COUNT(*) FROM clothes WHERE user_id = :user_id');
$stmtTotal->execute([':user_id' => $userId]);
$totalClothes = (int) $stmtTotal->fetchColumn();

// Ambil daftar pakaian sesuai filter + jumlah outfit yang memakainya
$sql = 'SELECT c.*, COUNT(oi.id) AS outfit_count
        FROM clothes c
        LEFT JOIN outfit_items oi ON oi.clothes_id = c.id
        WHERE c.user_id = :user_id';
$params = [':user_id' => $userId];

if ($categoryFilter !== 'Semua') {
    $sql .= ' AND c.category = :category';
    $params[':category'] = $categoryFilter;
}

if ($searchQuery !== '') {
    $sql .= ' AND (c.name LIKE :q1 OR c.color_name LIKE :q2 OR c.sub_category LIKE :q3)';
    $like = '%' . $searchQuery . '%';
    $params[':q1'] = $like;
    $params[':q2'] = $like;
    $params[':q3'] = $like;
}

$sql .= ' GROUP BY c.id ORDER BY c.created_at DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$clothesList = $stmt->fetchAll();

$success = $_SESSION['success'] ?? null;
$error = $_SESSION['error'] ?? null;
unset($_SESSION['success'], $_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Wardrobe — OutfitMaker</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/app.css">
</head>
<body>

  <?php require_once 'includes/navbar_app.php'; ?>

  <main class="main-content wardrobe-main">
    <div class="container">
      <div class="page-header wardrobe-page-header">
        <div>
          <h1>Lemari Pakaian Saya</h1>
          <p class="page-header-subtitle">Kelola semua pakaian yang kamu miliki dalam satu tempat dengan penataan visual yang elegan.</p>
        </div>
        <div class="page-header-actions">
          <span class="wardrobe-count-badge">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M12 6a2 2 0 1 0-2-2c0 1.02.83 1.72 2 2v2"/>
              <path d="M12 8 3 15.2A1 1 0 0 0 3.6 17h16.8a1 1 0 0 0 .6-1.8L12 8Z"/>
            </svg>
            <?= $totalClothes ?> Pakaian Tersimpan
          </span>
          <a href="wardrobe-form.php" class="btn btn-primary">+ Tambah Pakaian</a>
        </div>
      </div>

      <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
      <?php endif; ?>
      <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <div class="toolbar-row wardrobe-toolbar">
        <div class="filter-pills" role="tablist" aria-label="Filter Kategori Pakaian">
          <?php foreach ($allowedCategories as $cat): ?>
            <?php
              $url = 'wardrobe.php?category=' . urlencode($cat);
              if ($searchQuery !== '') {
                  $url .= '&q=' . urlencode($searchQuery);
              }
            ?>
            <a href="<?= $url ?>" class="filter-pill <?= $categoryFilter === $cat ? 'active' : '' ?>">
              <?= htmlspecialchars($cat) ?>
            </a>
          <?php endforeach; ?>
        </div>

        <form action="wardrobe.php" method="GET" class="search-form">
          <input type="hidden" name="category" value="<?= htmlspecialchars($categoryFilter) ?>">
          <span class="search-icon" aria-hidden="true">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="11" cy="11" r="8"/>
              <path d="m21 21-4.3-4.3"/>
            </svg>
          </span>
          <input
            type="text"
            name="q"
            class="search-input"
            placeholder="Cari pakaian..."
            value="<?= htmlspecialchars($searchQuery) ?>"
          >
        </form>
      </div>

      <?php if (empty($clothesList)): ?>
        <section class="empty-state wardrobe-empty-state">
          <div class="empty-state-icon" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 6a2 2 0 1 0-2-2c0 1.02.83 1.72 2 2v2"/>
              <path d="M12 8 3 15.2A1 1 0 0 0 3.6 17h16.8a1 1 0 0 0 .6-1.8L12 8Z"/>
            </svg>
            <?php if ($totalClothes === 0): ?>
              <span class="empty-state-zero">0</span>
            <?php endif; ?>
          </div>
          <?php if ($totalClothes === 0): ?>
            <h3>Lemari pakaianmu masih kosong.</h3>
            <p>Mulai bangun lemari digitalmu dengan menambahkan pakaian pertama sekarang untuk mulai meracik perpaduan gaya sehari-hari.</p>
            <a href="wardrobe-form.php" class="btn btn-primary">+ Tambah Pakaian Pertama</a>
          <?php else: ?>
            <h3>Pakaian tidak ditemukan.</h3>
            <p>Tidak ada pakaian yang cocok dengan filter atau kata kunci pencarianmu.</p>
            <a href="wardrobe.php" class="btn btn-secondary">Reset Filter</a>
          <?php endif; ?>
        </section>
      <?php else: ?>
        <section class="wardrobe-grid">
          <?php foreach ($clothesList as $item): ?>
            <article class="card clothes-card">
              <div class="clothes-thumb-wrap">
                <img
                  src="<?= htmlspecialchars($item['image_path']) ?>"
                  alt="<?= htmlspecialchars($item['name']) ?>"
                  class="clothes-thumb"
                >
                <span class="clothes-cat-badge"><?= htmlspecialchars($item['category']) ?></span>
              </div>

              <div class="clothes-card-meta">
                <div class="clothes-meta-color">
                  <span class="color-dot" style="background-color: <?= htmlspecialchars($item['color_hex']) ?>;"></span>
                  <span><?= htmlspecialchars($item['color_name']) ?></span>
                </div>
                <h2 class="clothes-title"><?= htmlspecialchars($item['name']) ?></h2>
              </div>

              <div class="clothes-card-actions">
                <a href="wardrobe-form.php?id=<?= (int) $item['id'] ?>" class="btn btn-card-action">
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/>
                  </svg>
                  Ubah
                </a>
                <button
                  type="button"
                  class="btn btn-card-action btn-card-danger btn-delete-clothes"
                  data-id="<?= (int) $item['id'] ?>"
                  data-name="<?= htmlspecialchars($item['name']) ?>"
                  data-outfit-count="<?= (int) $item['outfit_count'] ?>"
                >
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 6h18"/>
                    <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
                    <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                  </svg>
                  Hapus
                </button>
              </div>
            </article>
          <?php endforeach; ?>
        </section>
      <?php endif; ?>
    </div>
  </main>

  <!-- Modal Konfirmasi Hapus Pakaian -->
  <div class="modal-overlay" id="deleteClothesModal" role="dialog" aria-modal="true" aria-labelledby="deleteModalTitle">
    <div class="modal-box" style="max-width: 460px;">
      <h2 id="deleteModalTitle" style="font-size: 1.2rem; margin-bottom: 10px;">Hapus Pakaian?</h2>
      <p style="font-size: 0.92rem; color: var(--text-primary); margin-bottom: 8px;">
        Anda akan menghapus <strong id="deleteClothesName"></strong>.
      </p>
      <p id="deleteClothesWarning" style="font-size: 0.875rem; color: var(--text-secondary); margin-bottom: 22px;"></p>

      <form action="actions/clothes_delete.php" method="POST" style="display: flex; justify-content: flex-end; gap: 10px;">
        <?= csrf_field() ?>
        <input type="hidden" name="id" id="deleteClothesId" value="">
        <button type="button" class="btn btn-secondary btn-sm" id="cancelDeleteClothes">Batal</button>
        <button type="submit" class="btn btn-primary btn-sm" style="background-color: var(--danger);">Ya, Hapus Pakaian</button>
      </form>
    </div>
  </div>

  <?php require_once 'includes/footer.php'; ?>

  <script src="assets/js/main.js"></script>
  <script src="assets/js/wardrobe.js"></script>
</body>
</html>
