<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';

$active_nav = 'about';
$page_title = 'About — ' . SITE_NAME;
$page_description = 'About Lighthouse — an independent branding studio of designers, strategists, and writers.';

$team = db()->query("SELECT * FROM team WHERE status = 'active' ORDER BY sort_order ASC, id ASC")->fetchAll();

include __DIR__ . '/includes/site-header.php';
?>

<section class="page-header">
  <div class="container">
    <p class="eyebrow reveal">About the studio</p>
    <h1 class="reveal">A small studio. <em>Big</em> ambitions.</h1>
    <p class="page-lead reveal">
      Lighthouse is an independent branding studio of designers, strategists,
      and writers. We believe great brands are built slowly, with care.
    </p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="about-grid">
      <div class="about-copy reveal">
        <h2>Our story.</h2>
        <p>Lighthouse started in 2017 around a kitchen table in Jakarta, with a simple belief: that brands should feel less like marketing and more like culture — something people opt into, not something they put up with.</p>
        <p>Nine years later, we're a tight team across three cities, working with founders, in-house teams, and the occasional Fortune 500. Our work is varied; our standards aren't.</p>
        <div class="about-stats">
          <div><strong>2017</strong><span>Founded</span></div>
          <div><strong><?= count($team) ?></strong><span>Team members</span></div>
          <div><strong>3</strong><span>Cities</span></div>
        </div>
      </div>
      <div class="reveal"><div class="story-image" aria-hidden="true"></div></div>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="section-head reveal">
      <p class="eyebrow">What we believe</p>
      <h2>Four principles that guide every project.</h2>
    </div>
    <div class="grid values-grid">
      <div class="value-card reveal"><h3>Craft over speed.</h3><p>We'd rather ship one extraordinary thing than four mediocre ones. Time is the ingredient most studios skip.</p></div>
      <div class="value-card reveal"><h3>Strategy first.</h3><p>A pretty logo can't save a confused brand. We start with what you stand for, then make it look inevitable.</p></div>
      <div class="value-card reveal"><h3>Honest partnership.</h3><p>We tell you what we actually think — about your brand, your category, and our own work. No precious egos.</p></div>
      <div class="value-card reveal"><h3>Built to last.</h3><p>Trends fade. We design identities that age into themselves, not out of relevance in eighteen months.</p></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head reveal">
      <p class="eyebrow">The team</p>
      <h2>People behind the work.</h2>
      <p class="section-sub">A handful of designers, strategists, and writers who genuinely like spending their days on this stuff.</p>
    </div>
    <div class="grid team-grid team-grid-full">
      <?php foreach ($team as $m): ?>
        <figure class="team-card reveal">
          <?php if ($m['photo']): ?>
            <div class="avatar" style="background-image:url('<?= e($m['photo']) ?>');background-size:cover;background-position:center" aria-hidden="true"></div>
          <?php else: ?>
            <div class="avatar <?= e($m['avatar_gradient']) ?>" aria-hidden="true"></div>
          <?php endif; ?>
          <figcaption>
            <strong><?= e($m['name']) ?></strong>
            <span><?= e($m['role']) ?></span>
          </figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="cta-band">
  <div class="container cta-band-inner reveal">
    <div>
      <p class="eyebrow eyebrow-light">Working together</p>
      <h2>Let's make something good.</h2>
    </div>
    <a href="contact.php" class="btn btn-light">Start a project →</a>
  </div>
</section>

<?php include __DIR__ . '/includes/site-footer.php'; ?>
