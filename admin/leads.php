<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_admin();

// Handle status updates and delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf'] ?? '')) { flash_set('error', 'Invalid request.'); redirect('leads.php'); }
    $action = $_POST['action'] ?? '';
    $id     = (int)($_POST['id'] ?? 0);

    if ($action === 'status' && $id > 0) {
        $status = $_POST['status'] ?? 'new';
        if (in_array($status, ['new','read','handled','archived'], true)) {
            $s = db()->prepare("UPDATE leads SET status = ? WHERE id = ?");
            $s->execute([$status, $id]);
            flash_set('success', 'Lead marked as ' . $status . '.');
        }
        redirect('leads.php?id=' . $id);
    } elseif ($action === 'delete' && $id > 0) {
        $d = db()->prepare("DELETE FROM leads WHERE id = ?");
        $d->execute([$id]);
        flash_set('success', 'Lead deleted.');
        redirect('leads.php');
    }
}

$view_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$filter  = $_GET['filter'] ?? 'all';

// Auto-mark a viewed lead as "read" if it's still "new"
if ($view_id > 0) {
    $g = db()->prepare("SELECT * FROM leads WHERE id = ?");
    $g->execute([$view_id]);
    $viewed = $g->fetch();
    if ($viewed && $viewed['status'] === 'new') {
        $u = db()->prepare("UPDATE leads SET status = 'read' WHERE id = ?");
        $u->execute([$view_id]);
        $viewed['status'] = 'read';
    }
}

// Build list query with filter
$where = '';
$params = [];
if (in_array($filter, ['new','read','handled','archived'], true)) {
    $where = "WHERE status = ?";
    $params[] = $filter;
}

$stmt = db()->prepare("SELECT * FROM leads $where ORDER BY created_at DESC");
$stmt->execute($params);
$leads = $stmt->fetchAll();

$counts = [
    'all'      => (int)db()->query("SELECT COUNT(*) FROM leads")->fetchColumn(),
    'new'      => (int)db()->query("SELECT COUNT(*) FROM leads WHERE status='new'")->fetchColumn(),
    'read'     => (int)db()->query("SELECT COUNT(*) FROM leads WHERE status='read'")->fetchColumn(),
    'handled'  => (int)db()->query("SELECT COUNT(*) FROM leads WHERE status='handled'")->fetchColumn(),
    'archived' => (int)db()->query("SELECT COUNT(*) FROM leads WHERE status='archived'")->fetchColumn(),
];

$admin_active = 'leads';
$admin_title  = 'Leads';
include __DIR__ . '/_header.php';
?>

<!-- Filter tabs -->
<div class="filter-tabs" style="display:flex;flex-wrap:wrap;gap:.4rem;margin-bottom:1.5rem">
  <?php foreach (['all'=>'All', 'new'=>'New', 'read'=>'Read', 'handled'=>'Handled', 'archived'=>'Archived'] as $key => $label): ?>
    <a class="admin-btn admin-btn-sm <?= $filter === $key ? 'admin-btn-primary' : 'admin-btn-ghost' ?>"
       href="leads.php?filter=<?= e($key) ?>">
      <?= e($label) ?> <span class="muted" style="opacity:.7;margin-left:.25rem"><?= (int)$counts[$key] ?></span>
    </a>
  <?php endforeach; ?>
</div>

<?php if ($view_id > 0 && !empty($viewed)): ?>
  <!-- Lead detail view -->
  <div class="lead-layout">
    <div class="lead-card">
      <header style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:1rem;gap:1rem;flex-wrap:wrap">
        <div>
          <h2 style="font-size:1.3rem;margin-bottom:.25rem"><?= e($viewed['name']) ?></h2>
          <p class="muted" style="margin:0">
            <a href="mailto:<?= e($viewed['email']) ?>"><?= e($viewed['email']) ?></a>
            <?php if ($viewed['company']): ?> · <?= e($viewed['company']) ?><?php endif; ?>
          </p>
        </div>
        <span class="badge badge-<?= e($viewed['status']) ?>"><?= e($viewed['status']) ?></span>
      </header>
      <p class="muted small" style="margin-bottom:1.5rem"><?= e(format_date($viewed['created_at'])) ?></p>
      <div class="lead-message"><?= nl2br(e($viewed['message'])) ?></div>

      <div style="display:flex;flex-wrap:wrap;gap:.4rem;margin-top:2rem;padding-top:1.5rem;border-top:1px solid var(--line)">
        <?php foreach (['new'=>'Mark new','read'=>'Mark read','handled'=>'Mark handled','archived'=>'Archive'] as $st => $label): ?>
          <?php if ($viewed['status'] !== $st): ?>
            <form method="post" style="display:inline">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="status" />
              <input type="hidden" name="id" value="<?= (int)$viewed['id'] ?>" />
              <input type="hidden" name="status" value="<?= e($st) ?>" />
              <button class="admin-btn admin-btn-sm" type="submit"><?= e($label) ?></button>
            </form>
          <?php endif; ?>
        <?php endforeach; ?>
        <span class="filler" style="flex:1"></span>
        <a class="admin-btn admin-btn-sm admin-btn-primary" href="mailto:<?= e($viewed['email']) ?>?subject=Re: your project inquiry">Reply via email</a>
        <form method="post" style="display:inline" onsubmit="return confirm('Delete this lead permanently?');">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="delete" />
          <input type="hidden" name="id" value="<?= (int)$viewed['id'] ?>" />
          <button class="admin-btn admin-btn-sm admin-btn-danger" type="submit">Delete</button>
        </form>
      </div>
    </div>

    <aside class="lead-card lead-meta">
      <h3 style="font-size:.85rem;letter-spacing:.06em;text-transform:uppercase;color:var(--muted);margin-bottom:1rem">Details</h3>
      <dl>
        <dt>Name</dt><dd><?= e($viewed['name']) ?></dd>
        <dt>Email</dt><dd><a href="mailto:<?= e($viewed['email']) ?>"><?= e($viewed['email']) ?></a></dd>
        <dt>Company</dt><dd><?= e($viewed['company']) ?: '<span class="muted">—</span>' ?></dd>
        <dt>Budget</dt><dd><?= e($viewed['budget']) ?: '<span class="muted">—</span>' ?></dd>
        <dt>Submitted</dt><dd><?= e(format_date($viewed['created_at'])) ?></dd>
        <dt>IP</dt><dd class="muted small"><?= e($viewed['ip_address']) ?></dd>
        <dt>User agent</dt><dd class="muted small" style="font-size:.78rem;line-height:1.4"><?= e($viewed['user_agent']) ?></dd>
      </dl>
      <p style="margin-top:1.5rem"><a class="admin-link" href="leads.php?filter=<?= e($filter) ?>">← Back to list</a></p>
    </aside>
  </div>
<?php elseif (empty($leads)): ?>
  <div class="empty-state">
    <p>No leads <?= $filter !== 'all' ? 'in the "' . e($filter) . '" filter' : 'yet' ?>.</p>
    <p class="muted small">Submissions from the public contact form will appear here.</p>
  </div>
<?php else: ?>
  <table class="data-table">
    <thead><tr><th>Status</th><th>Name</th><th>Email</th><th>Company</th><th>Budget</th><th>Received</th><th class="actions"></th></tr></thead>
    <tbody>
      <?php foreach ($leads as $l): ?>
        <tr style="<?= $l['status'] === 'new' ? 'background:rgba(252,70,21,.025)' : '' ?>">
          <td><span class="badge badge-<?= e($l['status']) ?>"><?= e($l['status']) ?></span></td>
          <td><a href="leads.php?id=<?= (int)$l['id'] ?>"><strong><?= e($l['name']) ?></strong></a></td>
          <td class="muted"><?= e($l['email']) ?></td>
          <td class="muted"><?= e($l['company']) ?: '—' ?></td>
          <td class="muted"><?= e($l['budget']) ?: '—' ?></td>
          <td class="muted small"><?= e(format_date($l['created_at'])) ?></td>
          <td class="actions">
            <a class="admin-btn admin-btn-sm" href="leads.php?id=<?= (int)$l['id'] ?>">View</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>

<?php include __DIR__ . '/_footer.php'; ?>
