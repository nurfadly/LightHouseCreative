<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_admin();

$counts = [
    'works'        => (int)db()->query("SELECT COUNT(*) c FROM works")->fetchColumn(),
    'team'         => (int)db()->query("SELECT COUNT(*) c FROM team WHERE status='active'")->fetchColumn(),
    'testimonials' => (int)db()->query("SELECT COUNT(*) c FROM testimonials")->fetchColumn(),
    'leads_new'    => (int)db()->query("SELECT COUNT(*) c FROM leads WHERE status='new'")->fetchColumn(),
    'leads_total'  => (int)db()->query("SELECT COUNT(*) c FROM leads")->fetchColumn(),
];

$recent_leads = db()->query("SELECT * FROM leads ORDER BY created_at DESC LIMIT 5")->fetchAll();
$recent_works = db()->query("SELECT * FROM works ORDER BY updated_at DESC LIMIT 5")->fetchAll();

$admin_active = 'dashboard';
$admin_title  = 'Dashboard';
include __DIR__ . '/_header.php';
?>

<div class="stat-grid">
  <a class="stat-card" href="works.php">
    <span class="stat-label">Works</span>
    <span class="stat-value"><?= $counts['works'] ?></span>
  </a>
  <a class="stat-card" href="team.php">
    <span class="stat-label">Team</span>
    <span class="stat-value"><?= $counts['team'] ?></span>
  </a>
  <a class="stat-card" href="testimonials.php">
    <span class="stat-label">Testimonials</span>
    <span class="stat-value"><?= $counts['testimonials'] ?></span>
  </a>
  <a class="stat-card stat-accent" href="leads.php">
    <span class="stat-label">New leads</span>
    <span class="stat-value"><?= $counts['leads_new'] ?></span>
    <span class="stat-foot"><?= $counts['leads_total'] ?> total</span>
  </a>
</div>

<div class="dash-grid">
  <section class="card">
    <header class="card-head">
      <h2>Recent leads</h2>
      <a class="admin-link" href="leads.php">View all →</a>
    </header>
    <?php if (empty($recent_leads)): ?>
      <p class="muted">No leads yet — they’ll show up here as the contact form is used.</p>
    <?php else: ?>
      <ul class="list-stack">
        <?php foreach ($recent_leads as $l): ?>
          <li>
            <a href="leads.php?id=<?= (int)$l['id'] ?>">
              <strong><?= e($l['name']) ?></strong>
              <span class="muted small"><?= e($l['email']) ?> · <?= e(format_date($l['created_at'])) ?></span>
              <span class="badge badge-<?= e($l['status']) ?>"><?= e($l['status']) ?></span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </section>

  <section class="card">
    <header class="card-head">
      <h2>Recently updated works</h2>
      <a class="admin-link" href="works.php">View all →</a>
    </header>
    <?php if (empty($recent_works)): ?>
      <p class="muted">No work yet — <a href="work-edit.php">add your first project</a>.</p>
    <?php else: ?>
      <ul class="list-stack">
        <?php foreach ($recent_works as $w): ?>
          <li>
            <a href="work-edit.php?id=<?= (int)$w['id'] ?>">
              <strong><?= e($w['title']) ?></strong>
              <span class="muted small"><?= e($w['tag']) ?> · updated <?= e(format_date($w['updated_at'])) ?></span>
              <span class="badge badge-<?= e($w['status']) ?>"><?= e($w['status']) ?></span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </section>
</div>

<?php include __DIR__ . '/_footer.php'; ?>
