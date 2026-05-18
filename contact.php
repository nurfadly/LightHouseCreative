<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';

$active_nav = 'contact';
$page_title = 'Contact — ' . SITE_NAME;
$page_description = 'Get in touch with Lighthouse — start a project or just say hello.';

$errors = [];
$success = false;
$old = ['name' => '', 'email' => '', 'company' => '', 'budget' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['name','email','company','budget','message'] as $k) {
        $old[$k] = trim($_POST[$k] ?? '');
    }
    if ($old['name'] === '')                                      $errors[] = 'Please enter your name.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL))        $errors[] = 'Please enter a valid email address.';
    if ($old['message'] === '')                                   $errors[] = 'Please tell us a little about your project.';
    if (mb_strlen($old['message']) > 5000)                        $errors[] = 'Message is too long.';

    if (empty($errors)) {
        $stmt = db()->prepare("
            INSERT INTO leads (name, email, company, budget, message, ip_address, user_agent)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            mb_substr($old['name'], 0, 200),
            mb_substr($old['email'], 0, 200),
            mb_substr($old['company'], 0, 200),
            mb_substr($old['budget'], 0, 80),
            $old['message'],
            $_SERVER['REMOTE_ADDR']     ?? null,
            mb_substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
        ]);
        $success = true;
        $old = ['name' => '', 'email' => '', 'company' => '', 'budget' => '', 'message' => ''];
    }
}

include __DIR__ . '/includes/site-header.php';
?>

<section class="page-header">
  <div class="container">
    <p class="eyebrow reveal">Contact</p>
    <h1 class="reveal">Let's <em>talk</em>.</h1>
    <p class="page-lead reveal">Tell us a little about your brand and what you're trying to do. We typically reply within one business day.</p>
  </div>
</section>

<section class="section contact">
  <div class="container contact-grid">
    <div class="contact-copy reveal">
      <h2>Studio</h2>
      <ul class="contact-list">
        <li><span>Email</span><a href="mailto:hello@lighthouse.studio">hello@lighthouse.studio</a></li>
        <li><span>Studio</span>Jakarta · Singapore · Lisbon</li>
        <li><span>Social</span>@lighthouse.studio</li>
        <li><span>Press</span>press@lighthouse.studio</li>
      </ul>
      <div class="contact-aside">
        <h3>What happens next?</h3>
        <ol class="contact-steps">
          <li>You send the form, we read it within a business day.</li>
          <li>A short intro call to learn more about your project.</li>
          <li>A scoped proposal with timeline and investment.</li>
        </ol>
      </div>
    </div>
    <form class="contact-form reveal" method="post" novalidate>
      <?php if ($success): ?>
        <p class="form-status success" style="grid-column:1/-1">Thanks — we’ll be in touch within one business day.</p>
      <?php endif; ?>
      <?php if (!empty($errors)): ?>
        <div class="form-status" style="grid-column:1/-1">
          <?php foreach ($errors as $err) echo '<div>' . e($err) . '</div>'; ?>
        </div>
      <?php endif; ?>

      <div class="field"><label for="name">Name</label>
        <input type="text" id="name" name="name" required autocomplete="name" value="<?= e($old['name']) ?>" />
      </div>
      <div class="field"><label for="email">Email</label>
        <input type="email" id="email" name="email" required autocomplete="email" value="<?= e($old['email']) ?>" />
      </div>
      <div class="field"><label for="company">Company</label>
        <input type="text" id="company" name="company" autocomplete="organization" value="<?= e($old['company']) ?>" />
      </div>
      <div class="field"><label for="budget">Budget</label>
        <select id="budget" name="budget">
          <option value="">Select a range</option>
          <?php foreach (['Under $10k','$10k – $25k','$25k – $50k','$50k+'] as $b): ?>
            <option<?= $old['budget'] === $b ? ' selected' : '' ?>><?= e($b) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field field-full"><label for="message">Tell us about your project</label>
        <textarea id="message" name="message" rows="5" required><?= e($old['message']) ?></textarea>
      </div>
      <button type="submit" class="btn btn-primary">Send message</button>
    </form>
  </div>
</section>

<?php include __DIR__ . '/includes/site-footer.php'; ?>
