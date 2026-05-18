<?php
require_once __DIR__ . '/includes/helpers.php';
$active_nav = 'services';
$page_title = 'Services — ' . SITE_NAME;
$page_description = 'Services at Lighthouse — brand identity, strategy, digital, and packaging for ambitious companies.';
include __DIR__ . '/includes/site-header.php';
?>

<section class="page-header">
  <div class="container">
    <p class="eyebrow reveal">Services</p>
    <h1 class="reveal">What we do, and how we do it.</h1>
    <p class="page-lead reveal">We partner with founders and in-house teams across four core practices. Most engagements weave several of them together — that's where the magic happens.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid services-grid">
      <article class="service-card reveal"><div class="service-num">01</div><h3>Brand Identity</h3><p>Logo systems, typography, color, and the rules that hold it all together.</p>
        <ul><li>Visual identity</li><li>Logo &amp; wordmark</li><li>Brand guidelines</li><li>Type &amp; color systems</li></ul></article>
      <article class="service-card reveal"><div class="service-num">02</div><h3>Strategy &amp; Naming</h3><p>Positioning, narrative, and names that feel inevitable in hindsight.</p>
        <ul><li>Brand strategy</li><li>Naming &amp; verbal identity</li><li>Messaging frameworks</li><li>Audience &amp; market research</li></ul></article>
      <article class="service-card reveal"><div class="service-num">03</div><h3>Digital &amp; Web</h3><p>Beautifully crafted websites and product experiences, built to convert.</p>
        <ul><li>Web design</li><li>Art direction</li><li>Webflow / Next.js builds</li><li>Product &amp; UI design</li></ul></article>
      <article class="service-card reveal"><div class="service-num">04</div><h3>Packaging &amp; Print</h3><p>Tactile, considered packaging and editorial design that ages well.</p>
        <ul><li>Packaging systems</li><li>Editorial &amp; books</li><li>Print collateral</li><li>Production oversight</li></ul></article>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="section-head reveal">
      <p class="eyebrow">How we work</p>
      <h2>A four-phase process built for clarity.</h2>
      <p class="section-sub">Every engagement follows the same rhythm. The timeline flexes, but the shape doesn't.</p>
    </div>
    <ol class="process-list">
      <li class="process-step reveal"><span class="process-num">01</span><div><h3>Discover</h3><p>Stakeholder interviews, market mapping, and workshops to align on goals, audiences, and ambitions.</p></div></li>
      <li class="process-step reveal"><span class="process-num">02</span><div><h3>Define</h3><p>Positioning, narrative, and the strategic foundation that every design decision later rests on.</p></div></li>
      <li class="process-step reveal"><span class="process-num">03</span><div><h3>Design</h3><p>Identity systems, applications, and digital experiences — refined together in tight, focused sprints.</p></div></li>
      <li class="process-step reveal"><span class="process-num">04</span><div><h3>Deliver</h3><p>Guidelines, production-ready assets, and on-the-ground support as your team rolls everything out.</p></div></li>
    </ol>
  </div>
</section>

<section class="cta-band">
  <div class="container cta-band-inner reveal">
    <div><p class="eyebrow eyebrow-light">Ready to begin?</p><h2>Let's build something memorable.</h2></div>
    <a href="contact.php" class="btn btn-light">Start a project →</a>
  </div>
</section>

<?php include __DIR__ . '/includes/site-footer.php'; ?>
