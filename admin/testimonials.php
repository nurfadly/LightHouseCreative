<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_admin();

$edit_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$is_edit = $edit_id > 0;

$t = [
    'id' => 0, 'quote' => '', 'author_name' => '', 'author_role' => '',
    'work_id' => null, 'featured' => 1, 'sort_order' => 0,
];

if ($is_edit) {
    $s = db()->prepare("SELECT * FROM testimonials WHERE id = ?");
    $s->execute([$edit_id]);
    $t = $s->fetch();
    if (!$t) { flash_set('error', 'Testimonial not found.'); redirect('testimonials.php'); }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf'] ?? '')) { flash_set('error', 'Invalid request.'); redirect('testimonials.php'); }
    $action = $_POST['action'] ?? 'save';

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $d = db()->prepare("DELETE FROM testimonials WHERE id = ?");
        $d->execute([$id]);
        flash_set('success', 'Testimonial removed.');
        redirect('testimonials.php');
    }

    foreach (['quote','author_name','author_role'] as $k) $t[$k] = trim($_POST[$k] ?? '');
    $t['featured']   = isset($_POST['featured']) ? 1 : 0;
    $t['sort_order'] = (int)($_POST['sort_order'] ?? 0);
    $t['work_id']    = !empty($_POST['work_id']) ? (int)$_POST['work_id'] : null;

    if ($t['quote'] === '' || $t['author_name'] === '') {
        flash_set('error', 'Quote and author name are required.');
    } else {
        if ($is_edit) {
            $stmt = db()->prepare("UPDATE testimonials SET quote=?, author_name=?, author_role=?, work_id=?, featured=?, sort_order=? WHERE id=?");
            $stmt->execute([$t['quote'], $t['author_name'], $t['author_role'], $t['work_id'], $t['featured'], $t['sort_order'], $t['id']]);
            flash_set('success', 'Testimonial saved.');
        } else {
            $stmt = db()->prepare("INSERT INTO testimonials (quote, author_name, author_role, work_id, featured, sort_order) VALUES (?,?,?,?,?,?)");
            $stmt->execute([$t['quote'], $t['author_name'], $t['author_role'], $t['work_id'], $t['featured'], $t['sort_order']]);
            flash_set('success', 'Testimonial added.');
        }
        redirect('testimonials.php');
    }
}

$works = db()->query("SELECT id, title FROM works ORDER BY sort_order ASC, id ASC")->fetchAll();
$rows = db()->query("
    SELECT t.*, w.title AS work_title
    FROM testimonials t LEFT JOIN works w ON w.id = t.work_id
    ORDER BY t.sort_order ASC, t.id DESC
")->fetchAll();

$admin_active = 'testimonials';
$admin_title  = $is_edit ? 'Edit testimonial' : 'Testimonials';
include __DIR__ . '/_header.php';
?>

<div class="form-card" style="margin-bottom:1.5rem">
  <h2 style="margin-bottom:1rem;font-size:1rem"><?= $is_edit ? 'Edit testimonial' : 'Add testimonial' ?></h2>
  <form method="post">
    <?= csrf_field() ?>
    <?php if ($is_edit): ?><input type="hidden" name="id" value="<?= (int)$t['id'] ?>" /><?php endif; ?>
    <div class="form-grid">
      <div class="form-field full"><label>Quote *</label><textarea name="quote" rows="4" required><?= e($t['quote']) ?></textarea></div>
      <div class="form-field"><label>Author name *</label><input type="text" name="author_name" required value="<?= e($t['author_name']) ?>" /></div>
      <div class="form-field"><label>Author role</label><input type="text" name="author_role" placeholder="CEO, Northwind Coffee" value="<?= e($t['author_role']) ?>" /></div>
      <div class="form-field">
        <label>Linked work (optional)</label>
        <select name="work_id">
          <option value="">— Standalone —</option>
          <?php foreach ($works as $w): ?>
            <option value="<?= (int)$w['id'] ?>"<?= (int)$t['work_id'] === (int)$w['id'] ? ' selected' : '' ?>><?= e($w['title']) ?></option>
          <?php endforeach; ?>
        </select>
        <span class="help">If linked, this quote shows on that case study page.</span>
      </div>
      <div class="form-field"><label>Sort order</label><input type="number" name="sort_order" value="<?= (int)$t['sort_order'] ?>" /></div>
      <div class="form-field full"><label><input type="checkbox" name="featured" value="1"<?= !empty($t['featured']) ? ' checked' : '' ?> /> Featured (show on homepage)</label></div>
    </div>
    <div class="form-actions">
      <?php if ($is_edit): ?><a class="admin-btn admin-btn-ghost" href="testimonials.php">Cancel</a><?php endif; ?>
      <button class="admin-btn admin-btn-primary" type="submit"><?= $is_edit ? 'Save' : 'Add testimonial' ?></button>
    </div>
  </form>
</div>

<?php if (empty($rows)): ?>
  <div class="empty-state"><p>No testimonials yet.</p></div>
<?php else: ?>
  <table class="data-table">
    <thead><tr><th>Quote</th><th>Author</th><th>Linked work</th><th>Featured</th><th class="actions"></th></tr></thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td style="max-width:380px"><span class="muted">"</span><?= e(mb_strimwidth($r['quote'], 0, 110, '…')) ?><span class="muted">"</span></td>
          <td><strong><?= e($r['author_name']) ?></strong><div class="muted small"><?= e($r['author_role']) ?></div></td>
          <td class="muted"><?= e($r['work_title'] ?? '—') ?></td>
          <td><?= !empty($r['featured']) ? '<span class="badge badge-active">★</span>' : '<span class="muted small">no</span>' ?></td>
          <td class="actions">
            <a class="admin-btn admin-btn-sm" href="testimonials.php?id=<?= (int)$r['id'] ?>">Edit</a>
            <form method="post" style="display:inline" onsubmit="return confirm('Delete this testimonial?');">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="delete" />
              <input type="hidden" name="id" value="<?= (int)$r['id'] ?>" />
              <button class="admin-btn admin-btn-sm admin-btn-danger" type="submit">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>

<?php include __DIR__ . '/_footer.php'; ?>
