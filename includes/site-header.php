<?php
/**
 * Shared public-site header.
 * Set $page_title, $page_description, and $active_nav before including.
 */
require_once __DIR__ . '/helpers.php';
$active_nav      = $active_nav      ?? 'home';
$page_title      = $page_title      ?? SITE_NAME . ' — Creative & Branding Studio';
$page_description = $page_description ?? 'Lighthouse — a creative branding studio crafting bold identities and timeless design.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="<?= e($page_description) ?>" />
  <title><?= e($page_title) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="styles.css" />
</head>
<body data-page="<?= e($active_nav) ?>">
  <header class="site-header" id="siteHeader">
    <div class="container nav-wrap">
      <a href="index.php" class="logo" aria-label="<?= e(SITE_NAME) ?> home">
        <img src="lighthouse-logo.svg" alt="<?= e(SITE_NAME) ?>" class="logo-img" />
      </a>
      <nav class="nav" aria-label="Primary">
        <ul class="nav-list" id="navList">
          <li><a href="services.php"<?= $active_nav === 'services' ? ' class="is-active"' : '' ?>>Services</a></li>
          <li><a href="work.php"<?= $active_nav === 'work' ? ' class="is-active"' : '' ?>>Work</a></li>
          <li><a href="about.php"<?= $active_nav === 'about' ? ' class="is-active"' : '' ?>>About</a></li>
          <li><a href="contact.php"<?= $active_nav === 'contact' ? ' class="is-active"' : '' ?>>Contact</a></li>
        </ul>
      </nav>
      <a href="contact.php" class="btn btn-primary nav-cta">Start a project</a>
      <button class="nav-toggle" id="navToggle" aria-label="Toggle menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </header>
  <main>
