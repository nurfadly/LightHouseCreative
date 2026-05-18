<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';

$active_nav = 'work';
$page_title = 'Work — ' . SITE_NAME;
$page_description = 'Selected work from Lighthouse — branding, packaging, and digital projects.';

// Filter by category slug from ?cat=
$cat_slug = isset($_GET['cat']) ? trim($_GET['cat']) : '';

$categories = db()->query("SELECT * FROM categories ORDER BY sort_order ASC, name ASC")->fetchAll();

if ($cat_slug) {
    $stmt = db()->prepare("
        SELECT w.*, c.slug AS category_slug
        FROM works w
        LEFT JOIN categories c ON c.id = w.category_id
        WHERE w.status = 'published' AND c.slug = ?
        ORDER BY w.sort_order ASC, w.id ASC
    ");
    $stmt->execute([$cat_slug]);
    $works = $stmt->fetchAll();
} else {
    $works = db()->query("
        SELECT w.*, c.slug AS category_slug
        FROM works w
        LEFT JOIN categories c ON c.id = w.category_id
        WHERE w.status = 'published'
        ORDER BY w.sort_order ASC, w.id ASC
    ")->fetchAll();
}

include __DIR__ . '/includes/site-header.php';
?>

<section class="page-header">
  <div class="container">
    <p class="eyebrow reveal">Selected work</p>
    <h1 class="reveal">Brands we've shaped, projects we love.</h1>
    <p class="page-lead reveal">
      A handful of recent collaborations across identity, packaging, editorial,
      and digital. Each one a partnership built on craft and care.
    </p>
  </div>
</section>

<section class="filters-bar">
  <div class="container">
    <ul class="filter-list" role="tablist">
      <li><a class="filter <?= $cat_slug === '' ? 'is-active' : '' ?>" href="work.php">All</a></li>
      <?php foreach ($categories as $c): ?>
        <li><a class="filter <?= $cat_slug === $c['slug'] ? 'is-active' : '' ?>" href="work.php?cat=<?= e($c['slug']) ?>"><?= e($c['name']) ?></a></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php if (empty($works)): ?>
      <p style="text-align:center;color:var(--ink-soft);padding:3rem 0">No projects in this category yet.</p>
    <?php else: ?>
      <div class="grid work-grid">
        <?php foreach ($works as $w): ?>
          <a href="work-detail.php?slug=<?= e($w['slug']) ?>" class="work-card reveal">
            <?php if ($w['thumbnail']): ?>
              <div class="work-thumb" style="background-image:url('<?= e($w['thumbnail']) ?>');background-size:cover;background-position:center" aria-hidden="true"></div>
            <?php else: ?>
              <div class="work-thumb <?= e($w['thumb_gradient']) ?>" aria-hidden="true"></div>
            <?php endif; ?>
            <div class="work-meta">
              <span class="work-tag"><?= e($w['tag']) ?></span>
              <h3><?= e($w['title']) ?></h3>
              <p><?= e($w['excerpt']) ?></p>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<section class="cta-band">
  <div class="container cta-band-inner reveal">
    <div>
      <p class="eyebrow eyebrow-light">Your project, next.</p>
      <h2>See yourself on this page?</h2>
    </div>
    <a href="contact.php" class="btn btn-light">Start a project →</a>
  </div>
</section>

<?php include __DIR__ . '/includes/site-footer.php'; ?>
