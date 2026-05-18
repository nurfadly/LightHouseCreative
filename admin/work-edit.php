<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$is_edit = $id > 0;

$work = [
    'id' => 0, 'slug' => '', 'title' => '', 'tag' => '', 'excerpt' => '',
    'year' => '', 'client' => '', 'industry' => '', 'team_members' => '', 'duration' => '',
    'services_text' => '', 'brief' => '', 'approach' => '',
    'thumbnail' => '', 'hero_image' => '',
    'thumb_gradient' => 'work-thumb-1',
    'featured' => 0, 'sort_order' => 0, 'status' => 'published', 'category_id' => null,
];

if ($is_edit) {
    $s = db()->prepare("SELECT * FROM works WHERE id = ?");
    $s->execute([$id]);
    $work = $s->fetch();
    if (!$work) { flash_set('error', 'Project not found.'); redirect('works.php'); }
}

$categories = db()->query("SELECT * FROM categories ORDER BY sort_order ASC, name ASC")->fetchAll();
$gallery    = $is_edit
    ? db()->prepare("SELECT * FROM work_images WHERE work_id = ? ORDER BY sort_order ASC, id ASC")
    : null;
if ($gallery) { $gallery->execute([$id]); $gallery = $gallery->fetchAll(); } else $gallery = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf'] ?? '')) { flash_set('error', 'Invalid request.'); redirect('works.php'); }

    // Gather and sanitize fields
    foreach (['slug','title','tag','excerpt','year','client','industry','team_members','duration','services_text','brief','approach','thumb_gradient','status'] as $k) {
        $work[$k] = trim($_POST[$k] ?? '');
    }
    $work['featured']    = isset($_POST['featured']) ? 1 : 0;
    $work['sort_order']  = (int)($_POST['sort_order'] ?? 0);
    $work['category_id'] = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;

    if ($work['slug'] === '') $work['slug'] = slugify($work['title']);
    else                       $work['slug'] = slugify($work['slug']);
    if (!in_array($work['status'], ['draft','published'], true)) $work['status'] = 'published';

    $errors = [];
    if ($work['title'] === '') $errors[] = 'Title is required.';
    if ($work['slug'] === '')  $errors[] = 'Slug is required.';

    // Check slug uniqueness
    $u = db()->prepare("SELECT id FROM works WHERE slug = ? AND id <> ?");
    $u->execute([$work['slug'], $work['id']]);
    if ($u->fetch()) $errors[] = 'Slug must be unique.';

    // Image uploads
    foreach (['thumbnail' => 'work/thumb', 'hero_image' => 'work/hero'] as $field => $sub) {
        if (!empty($_FILES[$field]['name'])) {
            $saved = save_uploaded_image($_FILES[$field], $sub);
            if ($saved === null) $errors[] = ucfirst(str_replace('_',' ',$field)) . ' upload failed (check size/type).';
            else {
                delete_upload($work[$field]); // remove previous
                $work[$field] = $saved;
            }
        }
        if (!empty($_POST[$field . '_clear'])) {
            delete_upload($work[$field]);
            $work[$field] = '';
        }
    }

    // Gallery uploads (multi-file <input name="gallery[]" multiple>)
    $new_gallery = [];
    if (!empty($_FILES['gallery']['name'][0])) {
        foreach ($_FILES['gallery']['name'] as $i => $name) {
            if (!$name) continue;
            $single = [
                'name'     => $_FILES['gallery']['name'][$i],
                'type'     => $_FILES['gallery']['type'][$i],
                'tmp_name' => $_FILES['gallery']['tmp_name'][$i],
                'error'    => $_FILES['gallery']['error'][$i],
                'size'     => $_FILES['gallery']['size'][$i],
            ];
            $p = save_uploaded_image($single, 'work/gallery');
            if ($p) $new_gallery[] = $p;
        }
    }

    if (empty($errors)) {
        if ($is_edit) {
            $stmt = db()->prepare("
                UPDATE works SET slug=?, title=?, tag=?, excerpt=?, year=?, client=?, industry=?, team_members=?, duration=?,
                    services_text=?, brief=?, approach=?, thumbnail=?, hero_image=?, thumb_gradient=?,
                    featured=?, sort_order=?, status=?, category_id=?
                WHERE id=?
            ");
            $stmt->execute([
                $work['slug'], $work['title'], $work['tag'], $work['excerpt'], $work['year'], $work['client'],
                $work['industry'], $work['team_members'], $work['duration'], $work['services_text'],
                $work['brief'], $work['approach'], $work['thumbnail'] ?: null, $work['hero_image'] ?: null,
                $work['thumb_gradient'], $work['featured'], $work['sort_order'], $work['status'],
                $work['category_id'], $work['id']
            ]);
        } else {
            $stmt = db()->prepare("
                INSERT INTO works (slug, title, tag, excerpt, year, client, industry, team_members, duration,
                    services_text, brief, approach, thumbnail, hero_image, thumb_gradient,
                    featured, sort_order, status, category_id)
                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
            ");
            $stmt->execute([
                $work['slug'], $work['title'], $work['tag'], $work['excerpt'], $work['year'], $work['client'],
                $work['industry'], $work['team_members'], $work['duration'], $work['services_text'],
                $work['brief'], $work['approach'], $work['thumbnail'] ?: null, $work['hero_image'] ?: null,
                $work['thumb_gradient'], $work['featured'], $work['sort_order'], $work['status'],
                $work['category_id']
            ]);
            $id = (int)db()->lastInsertId();
            $work['id'] = $id;
            $is_edit = true;
        }

        // Save new gallery uploads
        if (!empty($new_gallery)) {
            $gi = db()->prepare("INSERT INTO work_images (work_id, image_path, sort_order) VALUES (?, ?, ?)");
            foreach ($new_gallery as $idx => $p) {
                $gi->execute([$id, $p, count($gallery) + $idx]);
            }
        }

        // Delete gallery items via checkbox
        if (!empty($_POST['delete_gallery']) && is_array($_POST['delete_gallery'])) {
            foreach ($_POST['delete_gallery'] as $gid) {
                $gid = (int)$gid;
                $gs = db()->prepare("SELECT image_path FROM work_images WHERE id = ? AND work_id = ?");
                $gs->execute([$gid, $id]);
                if ($row = $gs->fetch()) {
                    delete_upload($row['image_path']);
                    $dd = db()->prepare("DELETE FROM work_images WHERE id = ?");
                    $dd->execute([$gid]);
                }
            }
        }

        flash_set('success', 'Project saved.');
        redirect('work-edit.php?id=' . $id);
    } else {
        foreach ($errors as $err) flash_set('error', $err);
    }
}

$admin_active = 'works';
$admin_title  = $is_edit ? 'Edit project' : 'New project';
$admin_action_html = '<a class="admin-btn admin-btn-ghost" href="works.php">← Back to all work</a>';
include __DIR__ . '/_header.php';
?>

<form method="post" enctype="multipart/form-data" class="form-card">
  <?= csrf_field() ?>

  <div class="form-grid">
    <div class="form-field">
      <label>Title *</label>
      <input type="text" name="title" required value="<?= e($work['title']) ?>" />
    </div>
    <div class="form-field">
      <label>Slug (URL)</label>
      <input type="text" name="slug" placeholder="auto-generated from title" value="<?= e($work['slug']) ?>" />
      <span class="help">Used in URLs: <code>work-detail.php?slug=...</code></span>
    </div>

    <div class="form-field">
      <label>Tag</label>
      <input type="text" name="tag" placeholder="Identity · Packaging" value="<?= e($work['tag']) ?>" />
      <span class="help">Short text shown above the title on cards.</span>
    </div>
    <div class="form-field">
      <label>Category</label>
      <select name="category_id">
        <option value="">— None —</option>
        <?php foreach ($categories as $c): ?>
          <option value="<?= (int)$c['id'] ?>"<?= (int)$work['category_id'] === (int)$c['id'] ? ' selected' : '' ?>>
            <?= e($c['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
      <span class="help">Used for filtering on the Work page. Add more in <a href="categories.php">Categories</a>.</span>
    </div>

    <div class="form-field full">
      <label>Excerpt</label>
      <textarea name="excerpt" rows="2"><?= e($work['excerpt']) ?></textarea>
      <span class="help">One-line blurb shown on cards.</span>
    </div>

    <div class="form-field"><label>Year</label><input type="text" name="year" value="<?= e($work['year']) ?>" /></div>
    <div class="form-field"><label>Client</label><input type="text" name="client" value="<?= e($work['client']) ?>" /></div>
    <div class="form-field"><label>Industry</label><input type="text" name="industry" value="<?= e($work['industry']) ?>" /></div>
    <div class="form-field"><label>Duration</label><input type="text" name="duration" placeholder="12 weeks" value="<?= e($work['duration']) ?>" /></div>
    <div class="form-field full"><label>Services (text)</label><input type="text" name="services_text" placeholder="Brand strategy, identity, packaging" value="<?= e($work['services_text']) ?>" /></div>
    <div class="form-field full"><label>Team members</label><input type="text" name="team_members" placeholder="Maya, Daniel, Sofia" value="<?= e($work['team_members']) ?>" /></div>

    <div class="form-field full">
      <label>The brief (narrative)</label>
      <textarea name="brief" rows="5"><?= e($work['brief']) ?></textarea>
    </div>
    <div class="form-field full">
      <label>Our approach (narrative)</label>
      <textarea name="approach" rows="5"><?= e($work['approach']) ?></textarea>
    </div>

    <div class="form-field">
      <label>Thumbnail image</label>
      <?php if ($work['thumbnail']): ?>
        <div class="image-preview">
          <img src="../<?= e($work['thumbnail']) ?>" alt="" />
          <div class="img-actions">
            <label class="muted small"><input type="checkbox" name="thumbnail_clear" value="1" /> Remove</label>
          </div>
        </div>
      <?php endif; ?>
      <input type="file" name="thumbnail" accept="image/*" />
      <span class="help">Recommended: 1200×900px (4:3). Fallback gradient used if empty.</span>
    </div>
    <div class="form-field">
      <label>Fallback gradient</label>
      <select name="thumb_gradient">
        <?php foreach (thumb_gradient_options() as $val => $label): ?>
          <option value="<?= e($val) ?>"<?= $work['thumb_gradient'] === $val ? ' selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
      </select>
      <span class="help">Used when no thumbnail is uploaded.</span>
    </div>

    <div class="form-field full">
      <label>Hero image (case study top)</label>
      <?php if ($work['hero_image']): ?>
        <div class="image-preview">
          <img src="../<?= e($work['hero_image']) ?>" alt="" />
          <div class="img-actions">
            <label class="muted small"><input type="checkbox" name="hero_image_clear" value="1" /> Remove</label>
          </div>
        </div>
      <?php endif; ?>
      <input type="file" name="hero_image" accept="image/*" />
      <span class="help">Recommended: 1920×1080px (16:9).</span>
    </div>

    <?php if ($is_edit): ?>
      <div class="form-field full">
        <label>Gallery images</label>
        <?php if (!empty($gallery)): ?>
          <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:.75rem;margin-bottom:.5rem">
            <?php foreach ($gallery as $g): ?>
              <div class="image-preview" style="flex-direction:column;align-items:flex-start">
                <img src="../<?= e($g['image_path']) ?>" alt="" style="width:100%;height:100px" />
                <label class="muted small"><input type="checkbox" name="delete_gallery[]" value="<?= (int)$g['id'] ?>" /> Delete</label>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
        <input type="file" name="gallery[]" accept="image/*" multiple />
        <span class="help">Upload multiple images to appear on the case study page. Save changes to apply.</span>
      </div>
    <?php endif; ?>

    <div class="form-field">
      <label>Status</label>
      <select name="status">
        <option value="published"<?= $work['status'] === 'published' ? ' selected' : '' ?>>Published</option>
        <option value="draft"<?= $work['status'] === 'draft' ? ' selected' : '' ?>>Draft</option>
      </select>
    </div>
    <div class="form-field">
      <label>Sort order</label>
      <input type="number" name="sort_order" value="<?= (int)$work['sort_order'] ?>" />
      <span class="help">Lower numbers appear first.</span>
    </div>

    <div class="form-field full">
      <label><input type="checkbox" name="featured" value="1"<?= !empty($work['featured']) ? ' checked' : '' ?> /> Featured on homepage</label>
    </div>
  </div>

  <div class="form-actions">
    <?php if ($is_edit): ?>
      <a class="admin-btn admin-btn-ghost" target="_blank" rel="noopener" href="../work-detail.php?slug=<?= e($work['slug']) ?>">Preview</a>
    <?php endif; ?>
    <div class="filler"></div>
    <a class="admin-btn admin-btn-ghost" href="works.php">Cancel</a>
    <button type="submit" class="admin-btn admin-btn-primary"><?= $is_edit ? 'Save changes' : 'Create project' ?></button>
  </div>
</form>

<?php include __DIR__ . '/_footer.php'; ?>
