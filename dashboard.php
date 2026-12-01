<?php
require_once 'includes/auth_check.php';
require_once 'config/database.php';

$userId = (int) $_SESSION['user_id'];
$userName = $_SESSION['user_name'] ?? 'Pengguna';
$activePage = 'dashboard';

// Ringkasan jumlah pakaian & outfit milik user
$stmtCountClothes = $pdo->prepare('SELECT COUNT(*) FROM clothes WHERE user_id = :user_id');
$stmtCountClothes->execute([':user_id' => $userId]);
$totalClothes = (int) $stmtCountClothes->fetchColumn();

$stmtCountOutfits = $pdo->prepare('SELECT COUNT(*) FROM outfits WHERE user_id = :user_id');
$stmtCountOutfits->execute([':user_id' => $userId]);
$totalOutfits = (int) $stmtCountOutfits->fetchColumn();

// 4 pakaian terbaru
$stmtRecentClothes = $pdo->prepare(
    'SELECT id, name, category, color_hex, color_name, image_path
     FROM clothes
     WHERE user_id = :user_id
     ORDER BY created_at DESC
     LIMIT 4'
);
$stmtRecentClothes->execute([':user_id' => $userId]);
$recentClothes = $stmtRecentClothes->fetchAll();

// 4 outfit terbaru
$stmtRecentOutfits = $pdo->prepare(
    'SELECT id, name, occasion, description, created_at
     FROM outfits
     WHERE user_id = :user_id
     ORDER BY created_at DESC
     LIMIT 4'
);
$stmtRecentOutfits->execute([':user_id' => $userId]);
$recentOutfits = $stmtRecentOutfits->fetchAll();

// Ambil komponen pakaian untuk 4 outfit terbaru
$outfitItemsByOutfit = [];
$outfitsDetailMap = [];

if (!empty($recentOutfits)) {
    $outfitIds = array_map(fn($o) => (int) $o['id'], $recentOutfits);
    $placeholders = implode(',', array_fill(0, count($outfitIds), '?'));
    $sqlItems = "SELECT oi.outfit_id, oi.slot_type, c.id AS clothes_id, c.name, c.color_name, c.image_path
                 FROM outfit_items oi
                 INNER JOIN clothes c ON c.id = oi.clothes_id
                 WHERE oi.outfit_id IN ({$placeholders}) AND c.user_id = ?
                 ORDER BY FIELD(oi.slot_type, 'Atasan', 'Bawahan', 'Sepatu', 'Aksesori')";
    $stmtItems = $pdo->prepare($sqlItems);
    $stmtItems->execute(array_merge($outfitIds, [$userId]));

    foreach ($stmtItems->fetchAll() as $row) {
        $outfitItemsByOutfit[(int) $row['outfit_id']][] = $row;
    }

    foreach ($recentOutfits as $o) {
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

// Highlight outfit (ambil outfit terbaru jika ada)
$highlightOutfit = !empty($recentOutfits) ? $recentOutfits[0] : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard — OutfitMaker</title>
  <link rel="stylesheet" href="assets/css/style.css?v=3">
  <link rel="stylesheet" href="assets/css/app.css?v=3">
</head>
<body>

  <?php require_once 'includes/navbar_app.php'; ?>

  <main class="dashboard-main">
    <!-- Hero Banner (Full Width) -->
    <section class="dashboard-hero-editorial">
      <div class="container">
        <div class="dashboard-hero-content">
          <div class="dashboard-hero-kicker">Buat, Padukan &amp; Kenakan</div>
          <h1>Buat dan Pilih Outfit yang Ingin Kamu Kenakan.</h1>
          <p>Ubah foto pakaian menjadi item lemari digital yang bisa dipadukan kembali. Atau ceritakan rencanamu dan temukan pakaian terbaik hari ini.</p>
          <div class="dashboard-hero-actions">
            <a href="wardrobe-form.php" class="btn btn-primary">Tambah Pakaian</a>
            <a href="outfit-creator.php" class="btn-editorial-link">Kombinasikan Pakaian &rarr;</a>
          </div>

          <div class="dashboard-hero-stats">
            <div class="editorial-stat-item">
              <div class="editorial-stat-value"><?= $totalClothes ?></div>
              <div class="editorial-stat-label">Item Pakaian</div>
            </div>
            <div class="editorial-stat-divider" aria-hidden="true"></div>
            <div class="editorial-stat-item">
              <div class="editorial-stat-value"><?= $totalOutfits ?></div>
              <div class="editorial-stat-label">Outfit Tersimpan</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Section: Outfit Terbaru (Full Width) -->
    <section class="dashboard-section-outfits">
      <div class="container">
        <div class="dashboard-section-header">
          <div>
            <h2>Outfit Terbaru</h2>
            <p class="dashboard-section-sub">Kombinasi busana yang baru saja kamu rancang dan simpan untuk berbagai agenda.</p>
          </div>
          <a href="my-outfits.php" class="btn btn-primary">Lihat Semua Outfit</a>
        </div>

        <?php if (empty($recentOutfits)): ?>
          <div class="empty-state">
            <h3>Belum ada outfit tersimpan.</h3>
            <p>Mulai kombinasikan pakaian di lemarimu melalui Outfit Creator.</p>
            <a href="outfit-creator.php" class="btn btn-primary">+ Buat Outfit Sekarang</a>
          </div>
        <?php else: ?>
          <div class="dashboard-four-grid">
            <?php foreach ($recentOutfits as $outfit): ?>
              <?php
                $oid = (int) $outfit['id'];
                $items = $outfitItemsByOutfit[$oid] ?? [];
                $atasan = null; $bawahan = null; $sepatu = null; $aksesori = null;
                foreach ($items as $it) {
                    if ($it['slot_type'] === 'Atasan' && !$atasan) $atasan = $it;
                    elseif ($it['slot_type'] === 'Bawahan' && !$bawahan) $bawahan = $it;
                    elseif ($it['slot_type'] === 'Sepatu' && !$sepatu) $sepatu = $it;
                    elseif ($it['slot_type'] === 'Aksesori' && !$aksesori) $aksesori = $it;
                }
              ?>
              <article class="outfit-editorial-card">
                <div class="outfit-editorial-media">
                  <div class="outfit-editorial-collage">
                    <div class="outfit-editorial-slot">
                      <?= $atasan ? '<img src="' . htmlspecialchars($atasan['image_path']) . '" alt="' . htmlspecialchars($atasan['name']) . '">' : '<span class="outfit-collage-empty-slot">Atasan</span>' ?>
                    </div>
                    <div class="outfit-editorial-slot">
                      <?= $aksesori ? '<img src="' . htmlspecialchars($aksesori['image_path']) . '" alt="' . htmlspecialchars($aksesori['name']) . '">' : '<span class="outfit-collage-empty-slot">Aksesori</span>' ?>
                    </div>
                    <div class="outfit-editorial-slot">
                      <?= $bawahan ? '<img src="' . htmlspecialchars($bawahan['image_path']) . '" alt="' . htmlspecialchars($bawahan['name']) . '">' : '<span class="outfit-collage-empty-slot">Bawahan</span>' ?>
                    </div>
                    <div class="outfit-editorial-slot">
                      <?= $sepatu ? '<img src="' . htmlspecialchars($sepatu['image_path']) . '" alt="' . htmlspecialchars($sepatu['name']) . '">' : '<span class="outfit-collage-empty-slot">Sepatu</span>' ?>
                    </div>
                  </div>
                  <span class="outfit-editorial-badge"><?= htmlspecialchars($outfit['occasion']) ?></span>
                </div>

                <div class="outfit-editorial-body">
                  <h3 class="outfit-editorial-title"><?= htmlspecialchars($outfit['name']) ?></h3>
                  <p class="outfit-editorial-desc">
                    <?= $outfit['description'] ? htmlspecialchars($outfit['description']) : 'Kombinasi pakaian untuk ' . htmlspecialchars($outfit['occasion']) . '.' ?>
                  </p>

                  <div class="outfit-editorial-footer">
                    <span class="outfit-editorial-count"><?= count($items) ?> Item</span>
                    <button type="button" class="btn-editorial-detail btn-view-outfit" data-id="<?= $oid ?>">Detail &rarr;</button>
                  </div>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </section>

    <!-- Section: Pakaian Baru Ditambahkan (Full Width) -->
    <section class="dashboard-section-clothes">
      <div class="container">
        <div class="dashboard-section-header">
          <div>
            <div class="dashboard-section-kicker">Lemari Digital Terbaru</div>
            <h2>Pakaian Baru Ditambahkan</h2>
            <p class="dashboard-section-sub">Koleksi pakaian terbaru yang baru saja kamu masukkan ke lemari digitalmu.</p>
          </div>
          <a href="wardrobe-form.php" class="btn btn-primary">Tambah Pakaian +</a>
        </div>

        <?php if (empty($recentClothes)): ?>
          <div class="empty-state">
            <h3>Lemari pakaianmu masih kosong.</h3>
            <p>Tambahkan foto pakaian pertamamu untuk mulai menyusun outfit.</p>
            <a href="wardrobe-form.php" class="btn btn-primary">+ Tambah Pakaian</a>
          </div>
        <?php else: ?>
          <div class="dashboard-four-grid">
            <?php foreach ($recentClothes as $item): ?>
              <article class="clothes-editorial-card">
                <div class="clothes-editorial-media">
                  <img src="<?= htmlspecialchars($item['image_path']) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                  <a href="wardrobe.php" class="clothes-editorial-icon" title="Lihat di My Wardrobe" aria-label="Lihat di My Wardrobe">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                      <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                    </svg>
                  </a>
                </div>
                <div class="clothes-editorial-body">
                  <div class="clothes-editorial-cat"><?= htmlspecialchars($item['category']) ?></div>
                  <h3 class="clothes-editorial-title"><?= htmlspecialchars($item['name']) ?></h3>
                  <div class="clothes-editorial-color"><?= htmlspecialchars($item['color_name']) ?></div>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </section>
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

  <?php require_once 'includes/footer.php'; ?>

  <script>
    window.OUTFITS_DETAIL_MAP = <?= json_encode($outfitsDetailMap, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
  </script>
  <script src="assets/js/main.js"></script>
  <script src="assets/js/outfits.js"></script>
</body>
</html>
