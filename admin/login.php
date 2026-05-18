<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';
    if (admin_login($u, $p)) redirect('index.php');
    $error = 'Invalid username or password.';
}
if (is_admin_logged_in()) redirect('index.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sign in — <?= e(SITE_NAME) ?> Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,500&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="admin.css" />
</head>
<body class="admin-login-body">
  <main class="admin-login-card">
    <img src="../lighthouse-logo.svg" alt="<?= e(SITE_NAME) ?>" class="admin-login-logo" />
    <h1>Sign in</h1>
    <p class="admin-login-sub">Access your studio dashboard.</p>
    <?php if ($error): ?><div class="flash flash-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" class="admin-login-form">
      <label>Username
        <input type="text" name="username" required autofocus autocomplete="username" />
      </label>
      <label>Password
        <input type="password" name="password" required autocomplete="current-password" />
      </label>
      <button type="submit" class="admin-btn admin-btn-primary">Sign in</button>
    </form>
    <p class="admin-login-foot">Default credentials: <code>admin</code> / <code>admin123</code> — change immediately.</p>
  </main>
</body>
</html>
