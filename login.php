<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'includes/csrf.php';

// Jika sudah login, langsung arahkan ke dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = $_SESSION['error'] ?? null;
$success = $_SESSION['success'] ?? null;
$oldEmail = $_SESSION['old_email'] ?? '';
unset($_SESSION['error'], $_SESSION['success'], $_SESSION['old_email']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk — OutfitMaker</title>
  <link rel="stylesheet" href="assets/css/style.css?v=2">
  <link rel="stylesheet" href="assets/css/auth.css?v=4">
</head>
<body class="auth-page-body">

  <header class="auth-topbar">
    <div class="container">
      <a href="index.php" class="navbar-brand">OUTFITMAKER</a>
    </div>
  </header>

  <main class="auth-wrapper">
    <div class="auth-card">
      <div class="auth-visual">
        <div class="auth-visual-caption">
          <p class="auth-visual-quote">&ldquo;Buat dan Pilih Outfit yang Ingin Kamu Kenakan.&rdquo;</p>
        </div>
      </div>

      <div class="auth-form-side">
        <a href="index.php" class="auth-back-link">&larr; Kembali ke Beranda</a>

        <div class="auth-kicker">Akun Personal</div>
        <h1 class="auth-title">Selamat Datang Kembali</h1>
        <p class="auth-subtitle">Masuk ke akunmu dan lanjutkan mengatur koleksi outfit impian secara terarah.</p>

        <?php if ($error): ?>
          <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
          <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form action="actions/login_process.php" method="POST" novalidate>
          <?= csrf_field() ?>
          <div class="form-group auth-form-group">
            <label for="email" class="auth-label">Email</label>
            <div class="auth-input-wrap">
              <span class="auth-input-icon" aria-hidden="true">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                  <rect width="20" height="16" x="2" y="4" rx="1"/>
                  <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                </svg>
              </span>
              <input
                type="email"
                id="email"
                name="email"
                class="form-control auth-input"
                placeholder="nama@email.com"
                value="<?= htmlspecialchars($oldEmail) ?>"
                required
              >
            </div>
          </div>

          <div class="form-group auth-form-group">
            <label for="password" class="auth-label">Password</label>
            <div class="auth-input-wrap input-password-wrap">
              <span class="auth-input-icon" aria-hidden="true">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                  <rect width="18" height="11" x="3" y="11" rx="1"/>
                  <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
              </span>
              <input
                type="password"
                id="password"
                name="password"
                class="form-control auth-input"
                placeholder="Masukkan kata sandi"
                required
              >
              <button type="button" class="toggle-password-btn" data-target="password" aria-label="Tampilkan atau sembunyikan password">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                  <circle cx="12" cy="12" r="3"/>
                </svg>
              </button>
            </div>
          </div>

          <button type="submit" class="btn btn-primary auth-submit-btn">
            MASUK &rarr;
          </button>
        </form>

        <p class="auth-switch">
          Belum punya akun? <a href="register.php">Daftar sekarang</a>
        </p>

        <form action="actions/demo_login.php" method="POST" class="auth-demo-form">
          <?= csrf_field() ?>
          <button type="submit" class="auth-demo-link">Gunakan akun demo</button>
        </form>
      </div>
    </div>
  </main>

  <script>
    document.querySelectorAll('.toggle-password-btn').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var input = document.getElementById(btn.getAttribute('data-target'));
        if (!input) return;
        input.type = input.type === 'password' ? 'text' : 'password';
      });
    });
  </script>
</body>
</html>
