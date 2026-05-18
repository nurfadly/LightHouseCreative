<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_admin();

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    if (!csrf_check($_POST['csrf'] ?? '')) { flash_set('error', 'Invalid request.'); redirect('works.php'); }
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        // Remove uploaded images from disk first
        $s = db()->prepare("SELECT thumbnail, hero_image FROM works WHERE id = ?");
        $s->execute([$id]);
        if ($w = $s->fetch()) {
            delete_upload($w['thumbnail']);
            delete_upload($w['hero_image']);
        }
        $gs = db()->prepare("SELECT image_path FROM work_images WHERE work_id = ?");
        $gs->execute([$id]);
        foreach ($gs->fetchAll() as $g) delete_upload($g['image_path']);

        $ds = db()->prepare("DELETE FROM works WHERE id = ?");
        $ds->execute([$id]);
        flash_set('success', 'Project deleted.');
    }
    redirect('works.php');
}

$rows = db()->query("
    SELECT w.*, c.name AS category_name
    FROM works w LEFT JOIN categories c ON c.id = w.category_id
    ORDER BY w.sort_order ASC, w.id DESC
")->fetchAll();

$admin_active = 'works';
$admin_title  = 'Work';
$admin_action_html = '<a class="admin-btn admin-btn-primary" href="work-edit.php">+ New project</a>';
include __DIR__ . '/_header.php';
?>

<?php if (empty($rows)): ?>
  <div class="empty-state">
    <p>No projects yet.</p>
    <a class="admin-btn admin-btn-primary" href="work-edit.php">Add your first project</a>
  </div>
<?php else: ?>
  <table class="data-table">
    <thead>
      <tr>
        <th class="thumb-cell"></th>
        <th>Title</th>
        <th>Category</th>
        <th>Tag</th>
        <th>Year</th>
        <th>Status</th>
        <th class="actions"></th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($rows as $w): ?>
        <tr>
          <td>
            <?php if ($w['thumbnail']): ?>
              <div class="thumb" style="background-image:url('../<?= e($w['thumbnail']) ?>')"></div>
            <?php else: ?>
              <div class="thumb" style="background: linear-gradient(135deg, #2b1d12 0%, #c89366 100%)"></div>
            <?php endif; ?>
          </td>
          <td>
            <strong><?= e($w['title']) ?></strong>
            <?php if ($w['featured']): ?> <span class="badge" style="background:var(--accent);color:#fff;border-color:var(--accent)">★ Featured</span><?php endif; ?>
            <div class="muted small">/<?= e($w['slug']) ?></div>
          </td>
          <td><?= e($w['category_name'] ?? '—') ?></td>
          <td class="muted"><?= e($w['tag']) ?></td>
          <td><?= e($w['year']) ?></td>
          <td><span class="badge badge-<?= e($w['status']) ?>"><?= e($w['status']) ?></span></td>
          <td class="actions">
            <a class="admin-btn admin-btn-sm admin-btn-ghost" target="_blank" rel="noopener" href="../work-detail.php?slug=<?= e($w['slug']) ?>">View</a>
            <a class="admin-btn admin-btn-sm" href="work-edit.php?id=<?= (int)$w['id'] ?>">Edit</a>
            <form method="post" style="display:inline" onsubmit="return confirm('Delete this project? This cannot be undone.');">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="delete" />
              <input type="hidden" name="id" value="<?= (int)$w['id'] ?>" />
              <button class="admin-btn admin-btn-sm admin-btn-danger" type="submit">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>

<?php include __DIR__ . '/_footer.php'; ?>
