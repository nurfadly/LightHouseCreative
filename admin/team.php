<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_admin();

$edit_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$is_edit = $edit_id > 0;

$member = [
    'id' => 0, 'name' => '', 'role' => '', 'photo' => '',
    'avatar_gradient' => 'avatar-1', 'bio' => '',
    'sort_order' => 0, 'status' => 'active',
];

if ($is_edit) {
    $s = db()->prepare("SELECT * FROM team WHERE id = ?");
    $s->execute([$edit_id]);
    $member = $s->fetch();
    if (!$member) { flash_set('error', 'Team member not found.'); redirect('team.php'); }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf'] ?? '')) { flash_set('error', 'Invalid request.'); redirect('team.php'); }
    $action = $_POST['action'] ?? 'save';

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $g = db()->prepare("SELECT photo FROM team WHERE id = ?");
        $g->execute([$id]);
        if ($r = $g->fetch()) delete_upload($r['photo']);
        $d = db()->prepare("DELETE FROM team WHERE id = ?");
        $d->execute([$id]);
        flash_set('success', 'Team member removed.');
        redirect('team.php');
    }

    foreach (['name','role','bio','avatar_gradient','status'] as $k) {
        $member[$k] = trim($_POST[$k] ?? '');
    }
    $member['sort_order'] = (int)($_POST['sort_order'] ?? 0);
    if (!in_array($member['status'], ['active','inactive'], true)) $member['status'] = 'active';

    if ($member['name'] === '' || $member['role'] === '') {
        flash_set('error', 'Name and role are required.');
    } else {
        if (!empty($_FILES['photo']['name'])) {
            $saved = save_uploaded_image($_FILES['photo'], 'team');
            if ($saved === null) flash_set('error', 'Photo upload failed.');
            else { delete_upload($member['photo']); $member['photo'] = $saved; }
        }
        if (!empty($_POST['photo_clear'])) { delete_upload($member['photo']); $member['photo'] = ''; }

        if ($is_edit) {
            $stmt = db()->prepare("UPDATE team SET name=?, role=?, photo=?, avatar_gradient=?, bio=?, sort_order=?, status=? WHERE id=?");
            $stmt->execute([$member['name'], $member['role'], $member['photo'] ?: null, $member['avatar_gradient'], $member['bio'], $member['sort_order'], $member['status'], $member['id']]);
            flash_set('success', 'Team member saved.');
        } else {
            $stmt = db()->prepare("INSERT INTO team (name, role, photo, avatar_gradient, bio, sort_order, status) VALUES (?,?,?,?,?,?,?)");
            $stmt->execute([$member['name'], $member['role'], $member['photo'] ?: null, $member['avatar_gradient'], $member['bio'], $member['sort_order'], $member['status']]);
            flash_set('success', 'Team member added.');
        }
        redirect('team.php');
    }
}

$rows = db()->query("SELECT * FROM team ORDER BY sort_order ASC, id ASC")->fetchAll();

$admin_active = 'team';
$admin_title  = $is_edit ? 'Edit team member' : 'Team';
include __DIR__ . '/_header.php';
?>

<div class="form-card" style="margin-bottom:1.5rem">
  <h2 style="margin-bottom:1rem;font-size:1rem"><?= $is_edit ? 'Edit ' . e($member['name']) : 'Add team member' ?></h2>
  <form method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <?php if ($is_edit): ?><input type="hidden" name="id" value="<?= (int)$member['id'] ?>" /><?php endif; ?>
    <div class="form-grid">
      <div class="form-field"><label>Name *</label><input type="text" name="name" required value="<?= e($member['name']) ?>" /></div>
      <div class="form-field"><label>Role *</label><input type="text" name="role" required value="<?= e($member['role']) ?>" /></div>
      <div class="form-field full"><label>Bio</label><textarea name="bio" rows="2"><?= e($member['bio']) ?></textarea></div>

      <div class="form-field">
        <label>Photo</label>
        <?php if ($member['photo']): ?>
          <div class="image-preview">
            <img src="../<?= e($member['photo']) ?>" alt="" />
            <label class="muted small"><input type="checkbox" name="photo_clear" value="1" /> Remove</label>
          </div>
        <?php endif; ?>
        <input type="file" name="photo" accept="image/*" />
        <span class="help">Recommended: square 600×600px. Fallback gradient used otherwise.</span>
      </div>
      <div class="form-field">
        <label>Fallback gradient</label>
        <select name="avatar_gradient">
          <?php foreach (avatar_gradient_options() as $val => $label): ?>
            <option value="<?= e($val) ?>"<?= $member['avatar_gradient'] === $val ? ' selected' : '' ?>><?= e($label) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-field"><label>Sort order</label><input type="number" name="sort_order" value="<?= (int)$member['sort_order'] ?>" /></div>
      <div class="form-field">
        <label>Status</label>
        <select name="status">
          <option value="active"<?= $member['status']==='active'?' selected':'' ?>>Active</option>
          <option value="inactive"<?= $member['status']==='inactive'?' selected':'' ?>>Inactive</option>
        </select>
      </div>
    </div>
    <div class="form-actions">
      <?php if ($is_edit): ?><a class="admin-btn admin-btn-ghost" href="team.php">Cancel</a><?php endif; ?>
      <button class="admin-btn admin-btn-primary" type="submit"><?= $is_edit ? 'Save' : 'Add team member' ?></button>
    </div>
  </form>
</div>

<?php if (empty($rows)): ?>
  <div class="empty-state"><p>No team members yet.</p></div>
<?php else: ?>
  <table class="data-table">
    <thead><tr><th class="thumb-cell"></th><th>Name</th><th>Role</th><th>Sort</th><th>Status</th><th class="actions"></th></tr></thead>
    <tbody>
      <?php foreach ($rows as $m): ?>
        <tr>
          <td>
            <?php if ($m['photo']): ?>
              <div class="thumb" style="background-image:url('../<?= e($m['photo']) ?>');border-radius:50%"></div>
            <?php else: ?>
              <div class="thumb" style="background: linear-gradient(135deg, #ffd5b8 0%, #ff8a65 100%);border-radius:50%"></div>
            <?php endif; ?>
          </td>
          <td><strong><?= e($m['name']) ?></strong></td>
          <td class="muted"><?= e($m['role']) ?></td>
          <td><?= (int)$m['sort_order'] ?></td>
          <td><span class="badge badge-<?= e($m['status']) ?>"><?= e($m['status']) ?></span></td>
          <td class="actions">
            <a class="admin-btn admin-btn-sm" href="team.php?id=<?= (int)$m['id'] ?>">Edit</a>
            <form method="post" style="display:inline" onsubmit="return confirm('Remove this team member?');">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="delete" />
              <input type="hidden" name="id" value="<?= (int)$m['id'] ?>" />
              <button class="admin-btn admin-btn-sm admin-btn-danger" type="submit">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>

<?php include __DIR__ . '/_footer.php'; ?>
