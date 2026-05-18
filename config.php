<?php
/**
 * Lighthouse CMS — Configuration
 *
 * Edit the values below for your environment, then DO NOT commit
 * this file to a public repository (it contains credentials).
 */

// ------- Database -------
define('DB_HOST', 'localhost');
define('DB_NAME', 'lighthouse_cms');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// ------- Site -------
define('SITE_NAME', 'Lighthouse');
define('SITE_URL',  ''); // Optional — leave empty for relative paths

// ------- Uploads -------
// Path is relative to the document root. Make sure /uploads/ is writable
// by the web server (chmod 755 or 775 typically).
define('UPLOAD_DIR', __DIR__ . '/uploads');
define('UPLOAD_URL', 'uploads');
define('UPLOAD_MAX_BYTES', 5 * 1024 * 1024); // 5 MB
define('ALLOWED_IMAGE_TYPES', 'jpg,jpeg,png,webp,gif,svg');

// ------- Sessions -------
define('SESSION_NAME', 'lighthouse_admin');
define('SESSION_LIFETIME_SECONDS', 60 * 60 * 8); // 8 hours

// ------- Misc -------
define('TIMEZONE', 'Asia/Jakarta');
date_default_timezone_set(TIMEZONE);

// Show errors in development; hide them in production.
define('DEBUG', true);
if (DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}
