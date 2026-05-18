  </main>

  <footer class="site-footer">
    <div class="container footer-grid">
      <div>
        <a href="index.php" class="logo">
          <img src="lighthouse-logo.svg" alt="<?= e(SITE_NAME) ?>" class="logo-img logo-img-footer" />
        </a>
        <p class="footer-tag">A creative &amp; branding studio.</p>
      </div>
      <div>
        <h4>Studio</h4>
        <ul>
          <li><a href="about.php">About</a></li>
          <li><a href="work.php">Work</a></li>
          <li><a href="services.php">Services</a></li>
        </ul>
      </div>
      <div>
        <h4>Connect</h4>
        <ul>
          <li><a href="mailto:hello@lighthouse.studio">Email</a></li>
          <li><a href="#">Instagram</a></li>
          <li><a href="#">LinkedIn</a></li>
        </ul>
      </div>
      <div>
        <h4>Newsletter</h4>
        <p>Occasional notes on craft and identity.</p>
        <form class="newsletter" onsubmit="event.preventDefault(); this.querySelector('input').value=''; this.querySelector('.msg').textContent='Thanks — you’re in.';">
          <input type="email" placeholder="you@studio.com" required />
          <button type="submit" aria-label="Subscribe">→</button>
          <span class="msg"></span>
        </form>
      </div>
    </div>
    <div class="container footer-bottom">
      <p>© <?= date('Y') ?> <?= e(SITE_NAME) ?> Studio. All rights reserved.</p>
      <p>
        <a href="#">Privacy</a> ·
        <a href="#">Terms</a> ·
        <a href="admin/login.php" class="footer-admin-link">Sign in →</a>
      </p>
    </div>
  </footer>

  <script src="script.js"></script>
</body>
</html>
