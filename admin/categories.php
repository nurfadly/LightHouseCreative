<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf'] ?? '')) { flash_set('error', 'Invalid request.'); redirect('categories.php'); }
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $name = trim($_POST['name'] ?? '');
        $slug = trim($_POST['slug'] ?? '');
        if ($name === '') { flash_set('error', 'Name is required.'); redirect('categories.php'); }
        $slug = $slug !== '' ? slugify($slug) : slugify($name);
        try {
            $s = db()->prepare("INSERT INTO categories (name, slug, sort_order) VALUES (?, ?, ?)");
            $s->execute([$name, $slug, (int)($_POST['sort_order'] ?? 0)]);
            flash_set('success', 'Category added.');
        } catch (PDOException $e) {
            flash_set('error', 'Slug already exists.');
        }
    } elseif ($action === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $slug = slugify(trim($_POST['slug'] ?? ''));
        $sort = (int)($_POST['sort_order'] ?? 0);
        try {
            $s = db()->prepare("UPDATE categories SET name=?, slug=?, sort_order=? WHERE id=?");
            $s->execute([$name, $slug, $sort, $id]);
            flash_set('success', 'Category updated.');
        } catch (PDOException $e) { flash_set('error', 'Slug already exists.'); }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $s = db()->prepare("DELETE FROM categories WHERE id=?");
        $s->execute([$id]);
        flash_set('success', 'Category removed (works keep their data, just uncategorized).');
    }
    redirect('categories.php');
}

$rows = db()->query("
    SELECT c.*, (SELECT COUNT(*) FROM works w WHERE w.category_id = c.id) AS work_count
    FROM categories c ORDER BY c.sort_order ASC, c.name ASC
")->fetchAll();

$admin_active = 'categories';
$admin_title  = 'Categories';
include __DIR__ . '/_header.php';
?>

<!-- Add new category -->
<div class="form-card" style="margin-bottom:1.5rem">
  <h2 style="margin-bottom:1rem;font-size:1rem">Add new category</h2>
  <form method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="add" />
    <div class="form-grid">
      <div class="form-field"><label>Name *</label><input type="text" name="name" required /></div>
      <div class="form-field"><label>Slug</label><input type="text" name="slug" placeholder="auto" /></div>
      <div class="form-field"><label>Sort order</label><input type="number" name="sort_order" value="0" /></div>
    </div>
    <div class="form-actions"><button class="admin-btn admin-btn-primary" type="submit">Add category</button></div>
  </form>
</div>

<?php if (empty($rows)): ?>
  <div class="empty-state"><p>No categories yet.</p></div>
<?php else: ?>
  <!-- Define forms outside the table so each row can reference them via form="" attribute -->
  <?php foreach ($rows as $c): ?>
    <form method="post" id="cat-save-<?= (int)$c['id'] ?>" style="display:none">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="update" />
      <input type="hidden" name="id" value="<?= (int)$c['id'] ?>" />
    </form>
    <form method="post" id="cat-del-<?= (int)$c['id'] ?>" style="display:none"
          onsubmit="return confirm('Delete this category? Works in it become uncategorized.');">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="delete" />
      <input type="hidden" name="id" value="<?= (int)$c['id'] ?>" />
    </form>
  <?php endforeach; ?>

  <table class="data-table">
    <thead><tr><th>Name</th><th>Slug</th><th>Sort</th><th>Works</th><th class="actions"></th></tr></thead>
    <tbody>
    <?php foreach ($rows as $c): ?>
      <tr>
        <td><input type="text" name="name" value="<?= e($c['name']) ?>" required style="width:100%" form="cat-save-<?= (int)$c['id'] ?>" /></td>
        <td><input type="text" name="slug" value="<?= e($c['slug']) ?>" style="width:100%" form="cat-save-<?= (int)$c['id'] ?>" /></td>
        <td><input type="number" name="sort_order" value="<?= (int)$c['sort_order'] ?>" style="width:70px" form="cat-save-<?= (int)$c['id'] ?>" /></td>
        <td class="muted"><?= (int)$c['work_count'] ?></td>
        <td class="actions">
          <button class="admin-btn admin-btn-sm" type="submit" form="cat-save-<?= (int)$c['id'] ?>">Save</button>
          <button class="admin-btn admin-btn-sm admin-btn-danger" type="submit" form="cat-del-<?= (int)$c['id'] ?>">Delete</button>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>

<?php include __DIR__ . '/_footer.php'; ?>
