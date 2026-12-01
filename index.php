<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$isLoggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>OutfitMaker — Lemari Digital Pribadi &amp; Perencana Gaya</title>
  <link rel="stylesheet" href="assets/css/style.css?v=2">
  <link rel="stylesheet" href="assets/css/landing.css?v=3">
</head>
<body>

  <header class="navbar">
    <div class="container navbar-inner">
      <a href="index.php" class="navbar-brand">OUTFITMAKER</a>

      <nav class="navbar-public-links" aria-label="Navigasi Utama">
        <a href="#beranda">Beranda</a>
        <a href="#fitur">Fitur</a>
        <a href="#tentang">Tentang</a>
      </nav>

      <div class="navbar-actions">
        <?php if ($isLoggedIn): ?>
          <a href="dashboard.php" class="btn btn-primary">Ke Dashboard &rarr;</a>
        <?php else: ?>
          <a href="login.php" class="btn btn-secondary">Masuk</a>
          <a href="register.php" class="btn btn-primary">Daftar</a>
        <?php endif; ?>
      </div>
    </div>
  </header>

  <main>
    <!-- Hero Section -->
    <section id="beranda" class="hero-section">
      <div class="container">
        <div class="hero-content">
          <h1 class="hero-title">
            Atur Lemarimu,<br>
            <span class="font-serif-italic">Temukan Gayamu.</span>
          </h1>
          <p class="hero-subtitle">
            Kelola koleksi pakaianmu secara digital dan ciptakan kombinasi outfit yang sesuai dengan kepribadian serta agenda harianmu tanpa kerepotan.
          </p>
          <div class="hero-actions">
            <a href="<?= $isLoggedIn ? 'dashboard.php' : 'register.php' ?>" class="btn btn-primary">
              Mulai Sekarang &rarr;
            </a>
            <a href="#fitur" class="btn btn-secondary hero-btn-outline">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
              </svg>
              Jelajahi Fitur
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- Fitur Utama -->
    <section id="fitur" class="landing-section">
      <div class="container">
        <div class="section-header">
          <div class="section-kicker">Fitur Utama</div>
          <h2>Semua Kebutuhan Outfit dalam Satu Tempat</h2>
          <p>Solusi praktis dan terstruktur untuk merapikan lemari fisik ke format digital serta merencanakan penampilan harianmu dengan percaya diri.</p>
        </div>

        <div class="feature-grid">
          <article class="card feature-card">
            <div>
              <div class="feature-card-top">
                <div class="feature-icon" aria-hidden="true">
                  <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
                  </svg>
                </div>
                <span class="feature-tag">Manajemen Busana</span>
              </div>
              <h3>Lemari Digital</h3>
              <p>Catat dan kelola koleksi pakaian yang kamu miliki.</p>
              <p>Kategorisasi rapi untuk atasan, bawahan, alas kaki, hingga aksesori favoritmu dengan galeri visual yang jernih dan teratur.</p>
            </div>
            <div class="feature-footer-pill">
              <span class="feature-pill-left">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M12 6a2 2 0 1 0-2-2c0 1.02.83 1.72 2 2v2"/>
                  <path d="M12 8 3 15.2A1 1 0 0 0 3.6 17h16.8a1 1 0 0 0 .6-1.8L12 8Z"/>
                </svg>
                <span class="feature-mini-tags">
                  <span>Atasan</span>
                  <span>Bawahan</span>
                  <span>Alas Kaki</span>
                </span>
              </span>
            </div>
          </article>

          <article class="card feature-card">
            <div>
              <div class="feature-card-top">
                <div class="feature-icon" aria-hidden="true">
                  <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 3v18"/><path d="M3 12h18"/><circle cx="12" cy="12" r="3"/>
                  </svg>
                </div>
                <span class="feature-tag">Padu Padan Praktis</span>
              </div>
              <h3>Kombinasi Outfit</h3>
              <p>Padukan berbagai pakaian untuk menemukan kombinasi baru.</p>
              <p>Susun komposisi flat-lay terpadu tanpa bingung mencocokkan warna, bahan, dan siluet untuk berbagai momen istimewa maupun santai.</p>
            </div>
            <div class="feature-footer-pill">
              <span class="feature-pill-left">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <circle cx="12" cy="12" r="9"/>
                  <path d="M12 3v9l6 3"/>
                </svg>
                Harmonisasi Nuansa Warna
              </span>
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/>
              </svg>
            </div>
          </article>

          <article class="card feature-card">
            <div>
              <div class="feature-card-top">
                <div class="feature-icon" aria-hidden="true">
                  <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>
                  </svg>
                </div>
                <span class="feature-tag">Galeri Gaya Pribadi</span>
              </div>
              <h3>Koleksi Outfit</h3>
              <p>Simpan kombinasi favoritmu agar mudah ditemukan kembali.</p>
              <p>Dokumentasikan ide gaya terbaik untuk kuliah, kantor, hangout santai di akhir pekan, hingga acara formal agar selalu siap pakai kapan saja.</p>
            </div>
            <div class="feature-footer-pill">
              <span class="feature-pill-left">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <rect x="3" y="4" width="18" height="4"/>
                  <path d="M5 8v12h14V8"/>
                  <path d="M10 12h4"/>
                </svg>
                Arsip Inspirasi Siap Pakai
              </span>
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="9"/><path d="m9 12 2 2 4-4"/>
              </svg>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- Cara Kerja / Tentang -->
    <section id="tentang" class="landing-section landing-section-alt">
      <div class="container">
        <div class="section-header">
          <div class="section-kicker">Cara Kerja</div>
          <h2>Tiga Langkah Mudah Menata Penampilan</h2>
          <p>Hanya butuh beberapa menit untuk memulai gaya yang lebih teratur, terarah, dan percaya diri setiap hari.</p>
        </div>

        <div class="feature-grid">
          <article class="card step-card">
            <div class="step-header">
              <span class="step-number">01</span>
              <span class="step-icon-box" aria-hidden="true">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="3" y="3" width="18" height="18"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/>
                </svg>
              </span>
            </div>
            <h3>Tambahkan Pakaian</h3>
            <div class="step-kicker">Upload Foto dan Masukkan Koleksi</div>
            <p>Cukup cantumkan nama pakaian, pilih kategori, dan tentukan warna untuk inventarisasi busanamu yang rapi.</p>
            <div class="step-note">&bull; Mulai dari lemari yang ada</div>
          </article>

          <article class="card step-card">
            <div class="step-header">
              <span class="step-number">02</span>
              <span class="step-icon-box" aria-hidden="true">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M16 3h5v5"/><path d="M8 3H3v5"/><path d="M21 3l-7 7"/><path d="M3 21l7-7"/><path d="M16 21h5v-5"/><path d="M3 16v5h5"/>
                </svg>
              </span>
            </div>
            <h3>Kombinasikan Outfit</h3>
            <div class="step-kicker">Pilih Pakaian yang Ingin Kamu Padukan</div>
            <p>Cocokkan atasan, bawahan, sepatu, dan aksesori dalam kanvas komposisi visual untuk melihat keserasiannya secara langsung.</p>
            <div class="step-note">&bull; Eksperimen tanpa berantakan</div>
          </article>

          <article class="card step-card">
            <div class="step-header">
              <span class="step-number">03</span>
              <span class="step-icon-box" aria-hidden="true">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                </svg>
              </span>
            </div>
            <h3>Simpan Kombinasi</h3>
            <div class="step-kicker">Simpan Hasil Outfit Siap Pakai</div>
            <p>Beri nama acara atau momen, simpan ke galeri koleksi gayamu untuk referensi cepat di kemudian hari saat terburu-buru.</p>
            <div class="step-note">&bull; Siap dipakai setiap pagi</div>
          </article>
        </div>
      </div>
    </section>

    <!-- CTA Banner -->
    <section class="landing-section landing-cta-section">
      <div class="container">
        <div class="cta-banner">
          <div class="cta-kicker">Eksklusif &amp; Terbuka Untukmu</div>
          <h2>Siap Menata Lemari Digitalmu?</h2>
          <p>Mulai kelola pakaian dan temukan kombinasi outfit baru sekarang. Bebas biaya dan praktis digunakan kapan saja.</p>
          <div>
            <a href="<?= $isLoggedIn ? 'dashboard.php' : 'register.php' ?>" class="btn btn-cta-white">
              <?= $isLoggedIn ? 'Buka Dashboard &rarr;' : 'Daftar Akun Sekarang &rarr;' ?>
            </a>
          </div>
          <?php if (!$isLoggedIn): ?>
            <a href="login.php" class="cta-sublink">Sudah punya akun? Masuk di sini</a>
          <?php endif; ?>
        </div>
      </div>
    </section>
  </main>

  <?php require_once 'includes/footer.php'; ?>

</body>
</html>
