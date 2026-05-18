<?php
/**
 * Shared utilities.
 */
require_once __DIR__ . '/../config.php';

function e(?string $s): string {
    return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}

function slugify(string $s): string {
    $s = strtolower(trim($s));
    $s = preg_replace('/[^a-z0-9-]+/', '-', $s);
    $s = preg_replace('/-+/', '-', $s);
    return trim($s, '-');
}

/**
 * Save an uploaded image. Returns the relative path (e.g. "uploads/work/abc.jpg")
 * on success or null on failure. Validates extension and size.
 *
 * $subdir is appended to UPLOAD_DIR — e.g. "work", "team".
 */
function save_uploaded_image(array $file, string $subdir = ''): ?string {
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) return null;
    if ($file['size'] <= 0 || $file['size'] > UPLOAD_MAX_BYTES) return null;

    $allowed = array_map('trim', explode(',', strtolower(ALLOWED_IMAGE_TYPES)));
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed, true)) return null;

    // Light MIME sanity check (skip for SVG which finfo flags as text)
    if ($ext !== 'svg' && function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        if (!is_string($mime) || strpos($mime, 'image/') !== 0) return null;
    }

    $dest_dir = rtrim(UPLOAD_DIR, '/') . ($subdir ? '/' . trim($subdir, '/') : '');
    if (!is_dir($dest_dir)) {
        @mkdir($dest_dir, 0775, true);
    }

    $filename = bin2hex(random_bytes(8)) . '_' . time() . '.' . $ext;
    $dest_path = $dest_dir . '/' . $filename;
    if (!move_uploaded_file($file['tmp_name'], $dest_path)) return null;

    $rel = UPLOAD_URL . ($subdir ? '/' . trim($subdir, '/') : '') . '/' . $filename;
    return $rel;
}

/** Delete a stored upload by relative path, if it exists. */
function delete_upload(?string $rel): void {
    if (!$rel) return;
    $path = __DIR__ . '/../' . ltrim($rel, '/');
    if (is_file($path)) @unlink($path);
}

function redirect(string $url, int $code = 302): void {
    header('Location: ' . $url, true, $code);
    exit;
}

/** Flash messages — store a one-shot message in the session. */
function flash_set(string $type, string $message): void {
    if (session_status() === PHP_SESSION_NONE) session_start();
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}
function flash_get(): array {
    if (session_status() === PHP_SESSION_NONE) session_start();
    $out = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $out;
}

function format_date(?string $datetime, string $format = 'M j, Y · g:ia'): string {
    if (!$datetime) return '';
    try { return (new DateTime($datetime))->format($format); }
    catch (Exception $e) { return $datetime; }
}

/** Gradient class options shown in admin dropdowns. */
function thumb_gradient_options(): array {
    return [
        'work-thumb-1' => 'Coffee / earth',
        'work-thumb-2' => 'Sand / muted',
        'work-thumb-3' => 'Midnight / coral',
        'work-thumb-4' => 'Sage / green',
        'work-thumb-5' => 'Amber / orange',
        'work-thumb-6' => 'Forest / moss',
    ];
}
function avatar_gradient_options(): array {
    return [
        'avatar-1' => 'Peach',
        'avatar-2' => 'Blue',
        'avatar-3' => 'Rose',
        'avatar-4' => 'Sage',
    ];
}
