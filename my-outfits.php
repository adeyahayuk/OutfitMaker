<?php
require_once 'includes/auth_check.php';
require_once 'includes/csrf.php';
require_once 'config/database.php';

$userId = (int) $_SESSION['user_id'];
$activePage = 'outfits';

$allowedOccasions = ['Semua Acara', 'Kuliah', 'Hangout', 'Formal', 'Olahraga', 'Sehari-hari'];
$occasionFilter = $_GET['occasion'] ?? 'Semua Acara';
if (!in_array($occasionFilter, $allowedOccasions, true)) {
    $occasionFilter = 'Semua Acara';
}

$searchQuery = trim($_GET['q'] ?? '');
$sortOption = $_GET['sort'] ?? 'newest';
$allowedSorts = [
    'newest' => 'o.created_at DESC',
    'oldest' => 'o.created_at ASC',
    'name'   => 'o.name ASC',
];
$orderBySql = $allowedSorts[$sortOption] ?? $allowedSorts['newest'];
if (!array_key_exists($sortOption, $allowedSorts)) {
    $sortOption = 'newest';
}

// Total seluruh outfit milik user
$stmtTotal = $pdo->prepare('SELECT COUNT(*) FROM outfits WHERE user_id = :user_id');
$stmtTotal->execute([':user_id' => $userId]);
$totalOutfits = (int) $stmtTotal->fetchColumn();

// Ambil daftar outfit milik user sesuai filter & pencarian
$sql = 'SELECT o.id, o.name, o.occasion, o.description, o.created_at
        FROM outfits o
        WHERE o.user_id = :user_id';
$params = [':user_id' => $userId];

if ($occasionFilter !== 'Semua Acara') {
    $sql .= ' AND o.occasion = :occasion';
    $params[':occasion'] = $occasionFilter;
}

if ($searchQuery !== '') {
    $sql .= ' AND o.name LIKE :q';
    $params[':q'] = '%' . $searchQuery . '%';
}

$sql .= " ORDER BY {$orderBySql}";

$stmtOutfits = $pdo->prepare($sql);
$stmtOutfits->execute($params);
$outfits = $stmtOutfits->fetchAll();

// Ambil komponen pakaian untuk semua outfit yang tampil
$outfitItemsByOutfit = [];
$outfitsDetailMap = [];

if (!empty($outfits)) {
    $outfitIds = array_map(fn($o) => (int) $o['id'], $outfits);
    $placeholders = implode(',', array_fill(0, count($outfitIds), '?'));
    $sqlItems = "SELECT oi.outfit_id, oi.slot_type, c.id AS clothes_id, c.name, c.color_name, c.image_path
                 FROM outfit_items oi
                 INNER JOIN clothes c ON c.id = oi.clothes_id
                 WHERE oi.outfit_id IN ({$placeholders}) AND c.user_id = ?
                 ORDER BY FIELD(oi.slot_type, 'Atasan', 'Bawahan', 'Sepatu', 'Aksesori')";
    $stmtItems = $pdo->prepare($sqlItems);
    $stmtItems->execute(array_merge($outfitIds, [$userId]));

    foreach ($stmtItems->fetchAll() as $row) {
        $oid = (int) $row['outfit_id'];
        $outfitItemsByOutfit[$oid][] = $row;
    }

    foreach ($outfits as $o) {
        $oid = (int) $o['id'];
        $outfitsDetailMap[$oid] = [
            'id'                => $oid,
            'name'              => $o['name'],
            'occasion'          => $o['occasion'],
            'description'       => $o['description'] ?? '',
            'created_formatted' => date('d M Y', strtotime($o['created_at'])),
            'items'             => $outfitItemsByOutfit[$oid] ?? [],
        ];
    }
}

$success = $_SESSION['success'] ?? null;
$error = $_SESSION['error'] ?? null;
unset($_SESSION['success'], $_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Outfits — OutfitMaker</title>
  <link rel="stylesheet" href="assets/css/style.css?v=2">
  <link rel="stylesheet" href="assets/css/app.css?v=3">
</head>
<body>

  <?php require_once 'includes/navbar_app.php'; ?>

  <main class="main-content outfits-main">
    <div class="container">
      <div class="page-header outfits-page-header">
        <div>
          <h1>Koleksi Outfit Saya</h1>
          <p class="page-header-subtitle">Semua kombinasi outfit yang sudah kamu buat dan simpan.</p>
        </div>
        <div class="page-header-actions outfits-header-actions">
          <form action="my-outfits.php" method="GET" class="search-form outfits-search-form">
            <input type="hidden" name="occasion" value="<?= htmlspecialchars($occasionFilter) ?>">
            <input type="hidden" name="sort" value="<?= htmlspecialchars($sortOption) ?>">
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
              placeholder="Cari nama outfit..."
              value="<?= htmlspecialchars($searchQuery) ?>"
            >
          </form>
          <a href="outfit-creator.php" class="btn btn-primary">+ Buat Outfit Baru</a>
        </div>
      </div>

      <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
      <?php endif; ?>
      <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <div class="toolbar-row outfits-toolbar">
        <div class="filter-pills" role="tablist" aria-label="Filter Acara Outfit">
          <?php foreach ($allowedOccasions as $occ): ?>
            <?php
              $url = 'my-outfits.php?occasion=' . urlencode($occ) . '&sort=' . urlencode($sortOption);
              if ($searchQuery !== '') {
                  $url .= '&q=' . urlencode($searchQuery);
              }
            ?>
            <a href="<?= $url ?>" class="filter-pill <?= $occasionFilter === $occ ? 'active' : '' ?>">
              <?= htmlspecialchars($occ) ?>
            </a>
          <?php endforeach; ?>
        </div>

        <form action="my-outfits.php" method="GET" class="outfits-sort-form">
          <input type="hidden" name="occasion" value="<?= htmlspecialchars($occasionFilter) ?>">
          <input type="hidden" name="q" value="<?= htmlspecialchars($searchQuery) ?>">
          <label for="sortSelect" class="outfits-sort-label">Urutkan:</label>
          <select id="sortSelect" name="sort" class="sort-select" onchange="this.form.submit()">
            <option value="newest" <?= $sortOption === 'newest' ? 'selected' : '' ?>>Terbaru Ditambahkan</option>
            <option value="oldest" <?= $sortOption === 'oldest' ? 'selected' : '' ?>>Terlama</option>
            <option value="name" <?= $sortOption === 'name' ? 'selected' : '' ?>>Nama (A - Z)</option>
          </select>
        </form>
      </div>

      <?php if (empty($outfits)): ?>
        <section class="empty-state wardrobe-empty-state">
          <div class="empty-state-icon" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 6a2 2 0 1 0-2-2c0 1.02.83 1.72 2 2v2"/>
              <path d="M12 8 3 15.2A1 1 0 0 0 3.6 17h16.8a1 1 0 0 0 .6-1.8L12 8Z"/>
            </svg>
          </div>
          <?php if ($totalOutfits === 0): ?>
            <h3>Belum ada outfit yang disimpan.</h3>
            <p>Mulai buat kombinasi outfit pertamamu dari pakaian yang ada di lemari dan abadikan inspirasi gayamu.</p>
            <a href="outfit-creator.php" class="btn btn-primary">+ Buat Outfit Pertama</a>
          <?php else: ?>
            <h3>Outfit tidak ditemukan.</h3>
            <p>Tidak ada outfit yang sesuai dengan filter acara atau kata kunci pencarianmu.</p>
            <a href="my-outfits.php" class="btn btn-secondary">Reset Filter</a>
          <?php endif; ?>
        </section>
      <?php else: ?>
        <section class="outfits-grid">
          <?php foreach ($outfits as $outfit): ?>
            <?php
              $oid = (int) $outfit['id'];
              $items = $outfitItemsByOutfit[$oid] ?? [];
              $atasan = null;
              $bawahan = null;
              $sepatu = null;
              $aksesori = null;

              foreach ($items as $it) {
                  if ($it['slot_type'] === 'Atasan' && !$atasan) $atasan = $it;
                  elseif ($it['slot_type'] === 'Bawahan' && !$bawahan) $bawahan = $it;
                  elseif ($it['slot_type'] === 'Sepatu' && !$sepatu) $sepatu = $it;
                  elseif ($it['slot_type'] === 'Aksesori' && !$aksesori) $aksesori = $it;
              }
            ?>
            <article class="card outfit-card">
              <div class="outfit-collage">
                <span class="outfit-occasion-badge"><?= htmlspecialchars($outfit['occasion']) ?></span>

                <div class="outfit-collage-slot outfit-collage-main">
                  <?php if ($atasan): ?>
                    <img src="<?= htmlspecialchars($atasan['image_path']) ?>" alt="<?= htmlspecialchars($atasan['name']) ?>">
                  <?php else: ?>
                    <span class="outfit-collage-empty-slot">Tanpa Atasan</span>
                  <?php endif; ?>
                </div>

                <div class="outfit-collage-slot outfit-collage-acc">
                  <?php if ($aksesori): ?>
                    <img src="<?= htmlspecialchars($aksesori['image_path']) ?>" alt="<?= htmlspecialchars($aksesori['name']) ?>">
                  <?php else: ?>
                    <span class="outfit-collage-empty-slot">Aksesori</span>
                  <?php endif; ?>
                </div>

                <div class="outfit-collage-slot outfit-collage-wide">
                  <?php if ($bawahan): ?>
                    <img src="<?= htmlspecialchars($bawahan['image_path']) ?>" alt="<?= htmlspecialchars($bawahan['name']) ?>">
                  <?php else: ?>
                    <span class="outfit-collage-empty-slot">Tanpa Bawahan</span>
                  <?php endif; ?>
                </div>

                <div class="outfit-collage-slot outfit-collage-shoe">
                  <?php if ($sepatu): ?>
                    <img src="<?= htmlspecialchars($sepatu['image_path']) ?>" alt="<?= htmlspecialchars($sepatu['name']) ?>">
                  <?php else: ?>
                    <span class="outfit-collage-empty-slot">Tanpa Sepatu</span>
                  <?php endif; ?>
                </div>
              </div>

              <div class="outfit-card-body">
                <div class="outfit-meta-row">
                  <span class="outfit-meta-count">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                      <path d="M12 6a2 2 0 1 0-2-2c0 1.02.83 1.72 2 2v2"/>
                      <path d="M12 8 3 15.2A1 1 0 0 0 3.6 17h16.8a1 1 0 0 0 .6-1.8L12 8Z"/>
                    </svg>
                    <?= count($items) ?> Item
                  </span>
                </div>
                <h2 class="outfit-card-title"><?= htmlspecialchars($outfit['name']) ?></h2>
                <p class="outfit-card-desc">
                  <?= $outfit['description'] ? htmlspecialchars($outfit['description']) : 'Kombinasi pakaian tersimpan untuk acara ' . htmlspecialchars($outfit['occasion']) . '.' ?>
                </p>
              </div>

              <div class="outfit-card-actions">
                <button type="button" class="btn btn-primary btn-detail btn-view-outfit" data-id="<?= $oid ?>">
                  <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                    <circle cx="12" cy="12" r="3"/>
                  </svg>
                  Lihat Detail
                </button>
                <a href="outfit-creator.php?id=<?= $oid ?>" class="outfit-icon-btn" title="Edit Outfit" aria-label="Edit Outfit">
                  <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/>
                  </svg>
                </a>
                <button
                  type="button"
                  class="outfit-icon-btn danger btn-delete-outfit"
                  data-id="<?= $oid ?>"
                  data-name="<?= htmlspecialchars($outfit['name']) ?>"
                  title="Hapus Outfit"
                  aria-label="Hapus Outfit"
                >
                  <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 6h18"/>
                    <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
                    <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                  </svg>
                </button>
              </div>
            </article>
          <?php endforeach; ?>
        </section>
      <?php endif; ?>
    </div>
  </main>

  <!-- Modal Detail Outfit -->
  <div class="modal-overlay" id="detailOutfitModal" role="dialog" aria-modal="true" aria-labelledby="detailOutfitTitle">
    <div class="modal-box" style="max-width: 680px;">
      <div class="picker-modal-header">
        <div>
          <span class="badge" id="detailOutfitOccasion" style="margin-bottom: 8px;"></span>
          <h2 id="detailOutfitTitle" style="font-size: 1.35rem;"></h2>
          <p id="detailOutfitDate" class="text-muted" style="font-size: 0.82rem; margin-top: 2px;"></p>
        </div>
        <button type="button" class="picker-close-btn" id="closeDetailModal" aria-label="Tutup">&times;</button>
      </div>

      <p id="detailOutfitDesc" style="font-size: 0.92rem; color: var(--text-secondary); margin-bottom: 12px;"></p>
      <div class="detail-items-grid" id="detailOutfitItems"></div>

      <div class="picker-modal-footer" style="margin-top: 20px; justify-content: flex-end;">
        <a href="outfit-creator.php" id="detailEditLink" class="btn btn-primary btn-sm">Edit Kombinasi</a>
      </div>
    </div>
  </div>

  <!-- Modal Konfirmasi Hapus Outfit -->
  <div class="modal-overlay" id="deleteOutfitModal" role="dialog" aria-modal="true" aria-labelledby="deleteOutfitTitle">
    <div class="modal-box" style="max-width: 440px;">
      <h2 id="deleteOutfitTitle" style="font-size: 1.2rem; margin-bottom: 10px;">Hapus Outfit?</h2>
      <p style="font-size: 0.92rem; color: var(--text-secondary); margin-bottom: 22px;">
        Apakah Anda yakin ingin menghapus outfit <strong id="deleteOutfitName" style="color: var(--text-primary);"></strong>? Pakaian di dalam My Wardrobe tidak akan ikut terhapus.
      </p>

      <form action="actions/outfit_delete.php" method="POST" style="display: flex; justify-content: flex-end; gap: 10px;">
        <?= csrf_field() ?>
        <input type="hidden" name="id" id="deleteOutfitId" value="">
        <button type="button" class="btn btn-secondary btn-sm" id="cancelDeleteOutfit">Batal</button>
        <button type="submit" class="btn btn-primary btn-sm" style="background-color: var(--danger);">Ya, Hapus Outfit</button>
      </form>
    </div>
  </div>

  <?php require_once 'includes/footer.php'; ?>

  <script>
    window.OUTFITS_DETAIL_MAP = <?= json_encode($outfitsDetailMap, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
  </script>
  <script src="assets/js/main.js?v=2"></script>
  <script src="assets/js/outfits.js?v=2"></script>
</body>
</html>
