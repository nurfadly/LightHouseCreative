<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';

$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';
if (!$slug) { header('Location: work.php'); exit; }

$stmt = db()->prepare("
    SELECT w.*, c.name AS category_name, c.slug AS category_slug
    FROM works w LEFT JOIN categories c ON c.id = w.category_id
    WHERE w.slug = ? AND w.status = 'published' LIMIT 1
");
$stmt->execute([$slug]);
$work = $stmt->fetch();
if (!$work) {
    http_response_code(404);
    $active_nav = 'work';
    $page_title = 'Not found — ' . SITE_NAME;
    include __DIR__ . '/includes/site-header.php';
    echo '<section class="page-header"><div class="container"><h1>Project not found</h1><p class="page-lead">That project doesn\'t exist or hasn\'t been published yet.</p><p><a class="btn btn-ghost" href="work.php">← All work</a></p></div></section>';
    include __DIR__ . '/includes/site-footer.php';
    exit;
}

// Gallery images for this work
$gs = db()->prepare("SELECT * FROM work_images WHERE work_id = ? ORDER BY sort_order ASC, id ASC");
$gs->execute([$work['id']]);
$gallery = $gs->fetchAll();

// Linked testimonial (if any)
$ts = db()->prepare("SELECT * FROM testimonials WHERE work_id = ? ORDER BY sort_order ASC LIMIT 1");
$ts->execute([$work['id']]);
$linked_quote = $ts->fetch();

// Next project — first published work after this one (by sort_order, then id)
$ns = db()->prepare("
    SELECT slug, title, excerpt, thumbnail, thumb_gradient FROM works
    WHERE status = 'published' AND id <> ?
    ORDER BY sort_order ASC, id ASC LIMIT 1
");
$ns->execute([$work['id']]);
$next = $ns->fetch();

$active_nav = 'work';
$page_title = $work['title'] . ' — ' . SITE_NAME;
$page_description = $work['excerpt'] ?: ($work['title'] . ' case study');
include __DIR__ . '/includes/site-header.php';
?>

<div class="container breadcrumb"><a href="work.php">← All work</a></div>

<section class="case-hero">
  <div class="container case-hero-inner">
    <p class="eyebrow reveal">Case study<?= $work['year'] ? ' · ' . e($work['year']) : '' ?></p>
    <h1 class="reveal"><?= e($work['title']) ?>.</h1>
    <?php if ($work['excerpt']): ?>
      <p class="case-lead reveal"><?= e($work['excerpt']) ?></p>
    <?php endif; ?>
  </div>
</section>

<section class="case-hero-visual">
  <div class="container">
    <?php if ($work['hero_image']): ?>
      <div class="case-image case-image-1 reveal" style="background-image:url('<?= e($work['hero_image']) ?>');background-size:cover;background-position:center" aria-hidden="true"></div>
    <?php else: ?>
      <div class="case-image case-image-1 reveal" aria-hidden="true"></div>
    <?php endif; ?>
  </div>
</section>

<section class="section section-tight">
  <div class="container">
    <div class="case-meta-grid reveal">
      <?php if ($work['client']): ?><div class="case-meta-item"><span class="case-meta-label">Client</span><p><?= e($work['client']) ?></p></div><?php endif; ?>
      <?php if ($work['year']): ?><div class="case-meta-item"><span class="case-meta-label">Year</span><p><?= e($work['year']) ?></p></div><?php endif; ?>
      <?php if ($work['services_text']): ?><div class="case-meta-item"><span class="case-meta-label">Services</span><p><?= e($work['services_text']) ?></p></div><?php endif; ?>
      <?php if ($work['industry']): ?><div class="case-meta-item"><span class="case-meta-label">Industry</span><p><?= e($work['industry']) ?></p></div><?php endif; ?>
      <?php if ($work['team_members']): ?><div class="case-meta-item"><span class="case-meta-label">Team</span><p><?= e($work['team_members']) ?></p></div><?php endif; ?>
      <?php if ($work['duration']): ?><div class="case-meta-item"><span class="case-meta-label">Duration</span><p><?= e($work['duration']) ?></p></div><?php endif; ?>
    </div>
  </div>
</section>

<?php if ($work['brief']): ?>
<section class="section section-alt">
  <div class="container">
    <div class="case-narrative">
      <div class="case-narrative-left reveal">
        <p class="eyebrow">The brief</p>
        <h2>What we set out to do.</h2>
      </div>
      <div class="case-narrative-right reveal"><p><?= nl2br(e($work['brief'])) ?></p></div>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($gallery)): ?>
<section class="section section-tight">
  <div class="container">
    <?php if (count($gallery) >= 2): ?>
      <div class="case-image-pair">
        <?php foreach (array_slice($gallery, 0, 2) as $g): ?>
          <div class="case-image reveal" style="background-image:url('<?= e($g['image_path']) ?>');background-size:cover;background-position:center" aria-hidden="true"></div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="case-image reveal" style="background-image:url('<?= e($gallery[0]['image_path']) ?>');background-size:cover;background-position:center" aria-hidden="true"></div>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<?php if ($work['approach']): ?>
<section class="section">
  <div class="container">
    <div class="case-narrative">
      <div class="case-narrative-left reveal">
        <p class="eyebrow">Our approach</p>
        <h2>How we got there.</h2>
      </div>
      <div class="case-narrative-right reveal"><p><?= nl2br(e($work['approach'])) ?></p></div>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if (count($gallery) >= 3): ?>
<section class="section-tight">
  <div class="container">
    <div class="case-image-pair">
      <?php foreach (array_slice($gallery, 2, 2) as $g): ?>
        <div class="case-image reveal" style="background-image:url('<?= e($g['image_path']) ?>');background-size:cover;background-position:center" aria-hidden="true"></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($linked_quote): ?>
<section class="section">
  <div class="container">
    <blockquote class="case-quote reveal">
      <p>"<?= e($linked_quote['quote']) ?>"</p>
      <footer>
        <strong><?= e($linked_quote['author_name']) ?></strong>
        <span><?= e($linked_quote['author_role']) ?></span>
      </footer>
    </blockquote>
  </div>
</section>
<?php endif; ?>

<?php if ($next): ?>
<section class="next-project">
  <div class="container">
    <a href="work-detail.php?slug=<?= e($next['slug']) ?>" class="next-project-link reveal">
      <div>
        <p class="eyebrow">Next project</p>
        <h2><?= e($next['title']) ?></h2>
        <p class="next-project-sub"><?= e($next['excerpt']) ?></p>
      </div>
      <?php if ($next['thumbnail']): ?>
        <div class="next-project-thumb" style="background-image:url('<?= e($next['thumbnail']) ?>');background-size:cover;background-position:center" aria-hidden="true"></div>
      <?php else: ?>
        <div class="next-project-thumb <?= e($next['thumb_gradient']) ?>" aria-hidden="true"></div>
      <?php endif; ?>
    </a>
  </div>
</section>
<?php endif; ?>

<section class="cta-band">
  <div class="container cta-band-inner reveal">
    <div>
      <p class="eyebrow eyebrow-light">Your brand, next.</p>
      <h2>Have something like this in mind?</h2>
    </div>
    <a href="contact.php" class="btn btn-light">Start a project →</a>
  </div>
</section>

<?php include __DIR__ . '/includes/site-footer.php'; ?>
