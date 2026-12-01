<?php $activePage = $activePage ?? ''; ?>
<footer class="footer">
  <div class="container footer-inner">
    <div class="footer-brand-wrap">
      <div class="footer-brand">OUTFITMAKER</div>
      <p class="footer-tagline">Dirancang dengan presisi editorial untuk lemari impianmu.</p>
    </div>
    <nav class="footer-nav" aria-label="Navigasi Footer">
      <?php if (isset($_SESSION['user_id'])): ?>
        <a href="dashboard.php" class="<?= $activePage === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
        <a href="wardrobe.php" class="<?= $activePage === 'wardrobe' ? 'active' : '' ?>">My Wardrobe</a>
        <a href="outfit-creator.php" class="<?= $activePage === 'creator' ? 'active' : '' ?>">Outfit Creator</a>
        <a href="my-outfits.php" class="<?= $activePage === 'outfits' ? 'active' : '' ?>">My Outfits</a>
      <?php else: ?>
        <a href="index.php#beranda">Beranda</a>
        <a href="index.php#fitur">Fitur</a>
        <a href="index.php#tentang">Tentang</a>
        <a href="login.php">Masuk</a>
        <a href="register.php">Daftar</a>
      <?php endif; ?>
    </nav>
  </div>
</footer>
