<?php
/**
 * Navbar untuk halaman internal setelah login.
 * Gunakan variabel $activePage ('dashboard', 'wardrobe', 'creator', 'outfits') sebelum include.
 */
$activePage = $activePage ?? '';
$userName = $_SESSION['user_name'] ?? 'Pengguna';
$userInitial = mb_strtoupper(mb_substr($userName, 0, 1));
?>
<header class="navbar">
  <div class="container navbar-inner">
    <a href="dashboard.php" class="navbar-brand">OUTFITMAKER</a>

    <nav class="navbar-pill-nav" aria-label="Navigasi Aplikasi">
      <a href="dashboard.php" class="navbar-pill-link <?= $activePage === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
      <a href="wardrobe.php" class="navbar-pill-link <?= $activePage === 'wardrobe' ? 'active' : '' ?>">My Wardrobe</a>
      <a href="outfit-creator.php" class="navbar-pill-link <?= $activePage === 'creator' ? 'active' : '' ?>">Outfit Creator</a>
      <a href="my-outfits.php" class="navbar-pill-link <?= $activePage === 'outfits' ? 'active' : '' ?>">My Outfits</a>
    </nav>

    <div class="navbar-right">
      <span class="navbar-divider" aria-hidden="true"></span>
      <div class="user-menu">
        <button type="button" class="avatar-btn" id="userMenuToggle" aria-expanded="false" aria-label="Menu Pengguna">
          <span><?= htmlspecialchars($userInitial) ?></span>
        </button>
        <div class="user-dropdown" id="userDropdown">
          <div class="user-dropdown-header">
            <strong><?= htmlspecialchars($userName) ?></strong>
            <span>Akun Pribadi</span>
          </div>
          <a href="actions/logout.php" class="user-dropdown-logout">Keluar</a>
        </div>
      </div>
    </div>
  </div>
</header>
