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
$old = $_SESSION['old_register'] ?? ['name' => '', 'email' => ''];
unset($_SESSION['error'], $_SESSION['old_register']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Akun — OutfitMaker</title>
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
          <p class="auth-visual-quote">&ldquo;Atur Lemarimu, Temukan Gayamu.&rdquo;</p>
        </div>
      </div>

      <div class="auth-form-side">
        <a href="index.php" class="auth-back-link">&larr; Kembali ke Beranda</a>

        <h1 class="auth-title">Buat Akun OutfitMaker</h1>
        <p class="auth-subtitle">Mulai bangun lemari digital dan temukan gaya terbaikmu.</p>

        <?php if ($error): ?>
          <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="actions/register_process.php" method="POST" novalidate>
          <?= csrf_field() ?>
          <input type="hidden" name="agree_terms" value="1">

          <div class="form-group auth-form-group">
            <label for="name" class="auth-label">Nama Lengkap</label>
            <div class="auth-input-wrap">
              <span class="auth-input-icon" aria-hidden="true">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
                  <circle cx="12" cy="7" r="4"/>
                </svg>
              </span>
              <input
                type="text"
                id="name"
                name="name"
                class="form-control auth-input auth-input-filled"
                placeholder="cth. Sarah Wijaya"
                value="<?= htmlspecialchars($old['name']) ?>"
                required
              >
            </div>
          </div>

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
                class="form-control auth-input auth-input-filled"
                placeholder="nama@email.com"
                value="<?= htmlspecialchars($old['email']) ?>"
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
                class="form-control auth-input auth-input-filled"
                placeholder="Minimal 8 karakter"
                minlength="8"
                required
              >
              <button type="button" class="toggle-password-btn" data-target="password" aria-label="Tampilkan atau sembunyikan password">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                  <circle cx="12" cy="12" r="3"/>
                </svg>
              </button>
            </div>
            <div class="auth-hint">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/>
              </svg>
              Gunakan kombinasi minimal 8 karakter
            </div>
          </div>

          <div class="form-group auth-form-group">
            <label for="confirm_password" class="auth-label">Konfirmasi Password</label>
            <div class="auth-input-wrap input-password-wrap">
              <span class="auth-input-icon" aria-hidden="true">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>
                  <path d="M3 3v5h5"/>
                  <path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/>
                </svg>
              </span>
              <input
                type="password"
                id="confirm_password"
                name="confirm_password"
                class="form-control auth-input auth-input-filled"
                placeholder="Ulangi kata sandi"
                minlength="8"
                required
              >
              <button type="button" class="toggle-password-btn" data-target="confirm_password" aria-label="Tampilkan atau sembunyikan konfirmasi password">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                  <circle cx="12" cy="12" r="3"/>
                </svg>
              </button>
            </div>
          </div>

          <button type="submit" class="btn btn-primary auth-submit-btn">
            BUAT AKUN &rarr;
          </button>
        </form>

        <p class="auth-switch">
          Sudah punya akun? <a href="login.php" class="auth-switch-upper">MASUK</a>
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
