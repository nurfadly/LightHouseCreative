<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';

$active_nav = 'home';
$page_title = SITE_NAME . ' — Creative & Branding Studio';
$page_description = 'Lighthouse — a creative branding studio crafting bold identities and timeless design.';

// Featured work (top 2)
$featured = db()->query("
    SELECT w.*, c.slug AS category_slug
    FROM works w
    LEFT JOIN categories c ON c.id = w.category_id
    WHERE w.status = 'published' AND w.featured = 1
    ORDER BY w.sort_order ASC, w.id ASC
    LIMIT 2
")->fetchAll();

// Testimonials (top 3 featured)
$testimonials = db()->query("
    SELECT * FROM testimonials WHERE featured = 1
    ORDER BY sort_order ASC, id ASC LIMIT 3
")->fetchAll();

include __DIR__ . '/includes/site-header.php';
?>

<!-- HERO -->
<section class="hero">
  <div class="container hero-inner">
    <p class="eyebrow reveal">Creative &amp; Branding Studio</p>
    <h1 class="hero-title reveal">We build <em>brands</em> people remember.</h1>
    <p class="hero-sub reveal">
      A small studio with big ideas. We help ambitious companies craft identities,
      experiences, and stories that stand out in a noisy world.
    </p>
    <div class="hero-actions reveal">
      <a href="work.php" class="btn btn-primary">See our work</a>
      <a href="contact.php" class="btn btn-ghost">Get in touch →</a>
    </div>
    <div class="hero-meta reveal">
      <div><strong>120+</strong><span>Projects shipped</span></div>
      <div><strong>40+</strong><span>Happy clients</span></div>
      <div><strong>9</strong><span>Years in the craft</span></div>
    </div>
  </div>
</section>

<!-- CLIENT LOGOS -->
<section class="clients" aria-label="Trusted by">
  <div class="container">
    <p class="clients-label">Trusted by teams at</p>
    <div class="clients-row">
      <span>NORTHWIND</span><span>Lumen&amp;Co</span><span>FIELDNOTES</span>
      <span>Atlas/Type</span><span>OAKLEAF</span><span>Halcyon</span>
    </div>
  </div>
</section>

<!-- FEATURED WORK -->
<section class="section section-alt">
  <div class="container">
    <div class="section-head reveal">
      <p class="eyebrow">Selected work</p>
      <h2>A few projects we're proud of.</h2>
    </div>
    <div class="grid work-grid">
      <?php foreach ($featured as $w): ?>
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
    <div class="center-cta reveal">
      <a href="work.php" class="btn btn-ghost">See more work →</a>
    </div>
  </div>
</section>

<!-- TESTIMONIALS -->
<section class="section">
  <div class="container">
    <div class="section-head reveal">
      <p class="eyebrow">Kind words</p>
      <h2>What our clients say.</h2>
    </div>
    <div class="grid testimonial-grid">
      <?php foreach ($testimonials as $t): ?>
        <blockquote class="testimonial reveal">
          <p>"<?= e($t['quote']) ?>"</p>
          <footer>
            <strong><?= e($t['author_name']) ?></strong>
            <span><?= e($t['author_role']) ?></span>
          </footer>
        </blockquote>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA BAND -->
<section class="cta-band">
  <div class="container cta-band-inner reveal">
    <div>
      <p class="eyebrow eyebrow-light">Let's talk</p>
      <h2>Have a project in mind?</h2>
    </div>
    <a href="contact.php" class="btn btn-light">Start a project →</a>
  </div>
</section>

<?php include __DIR__ . '/includes/site-footer.php'; ?>
