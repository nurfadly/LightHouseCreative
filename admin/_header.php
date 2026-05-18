<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_admin();

$admin_active = $admin_active ?? '';
$admin_title  = $admin_title  ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= e($admin_title) ?> — <?= e(SITE_NAME) ?> Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="admin.css" />
</head>
<body>
  <div class="admin-shell">
    <aside class="admin-sidebar">
      <a class="admin-brand" href="index.php">
        <img src="../lighthouse-logo.svg" alt="<?= e(SITE_NAME) ?>" />
      </a>
      <nav class="admin-nav">
        <a href="index.php"        class="<?= $admin_active === 'dashboard'   ? 'is-active' : '' ?>">Dashboard</a>
        <a href="works.php"        class="<?= $admin_active === 'works'       ? 'is-active' : '' ?>">Work</a>
        <a href="categories.php"   class="<?= $admin_active === 'categories'  ? 'is-active' : '' ?>">Categories</a>
        <a href="team.php"         class="<?= $admin_active === 'team'        ? 'is-active' : '' ?>">Team</a>
        <a href="testimonials.php" class="<?= $admin_active === 'testimonials'? 'is-active' : '' ?>">Testimonials</a>
        <a href="leads.php"        class="<?= $admin_active === 'leads'       ? 'is-active' : '' ?>">Leads</a>
      </nav>
      <div class="admin-sidebar-foot">
        <div class="admin-user"><?= e(current_admin_username()) ?></div>
        <a class="admin-logout" href="logout.php">Sign out</a>
        <a class="admin-view-site" href="../index.php" target="_blank" rel="noopener">View site ↗</a>
      </div>
    </aside>
    <main class="admin-main">
      <header class="admin-topbar">
        <h1><?= e($admin_title) ?></h1>
        <?php if (!empty($admin_action_html)) echo $admin_action_html; ?>
      </header>
      <div class="admin-content">
        <?php foreach (flash_get() as $f): ?>
          <div class="flash flash-<?= e($f['type']) ?>"><?= e($f['message']) ?></div>
        <?php endforeach; ?>
