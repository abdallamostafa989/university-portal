<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/ui.php';

if (current_student()) {
    header('Location: dashboard.php');
    exit;
}

page_head('Student Portal');
?>
<nav class="nav">
  <div class="brand">
    <?php brand_mark(); ?>
    <div class="brand-text">
      <span class="brand-name">Computer Science University</span>
      <span class="brand-sub">Faculty of Computing &amp; Information</span>
    </div>
  </div>
  <a class="btn btn-ghost" href="admin_login.php">Admin Portal</a>
</nav>

<div class="hero">
  <div class="hero-badge">Admissions Open · Fall 2026</div>
  <h1>Build the future,<br><span class="grad">one commit at a time.</span></h1>
  <p class="hero-sub">One portal for your whole semester: pay your fees, register your courses, and get your books and sheets — in order, with no queues and no paper.</p>
  <div class="hero-actions">
    <a class="btn btn-primary btn-lg" href="login.php">Student Login</a>
    <a class="btn btn-ghost btn-lg" href="#features">How it works</a>
  </div>
  <div class="hero-stats">
    <div class="stat"><span class="stat-num">5</span><span class="stat-label">Core courses</span></div>
    <div class="stat"><span class="stat-num">3</span><span class="stat-label">Simple steps</span></div>
    <div class="stat"><span class="stat-num">24/7</span><span class="stat-label">Online services</span></div>
  </div>
</div>

<div id="features" class="features">
  <div class="feature-card">
    <div class="feature-ico">1</div>
    <h3>Pay Fees</h3>
    <p>Settle your semester fees online in seconds. The finance office confirms your payment from the admin portal, and the next step opens right away.</p>
  </div>
  <div class="feature-card">
    <div class="feature-ico">2</div>
    <h3>Register Courses</h3>
    <p>Once your payment is confirmed, course registration unlocks. Pick your subjects from the five core computer-science courses.</p>
  </div>
  <div class="feature-card">
    <div class="feature-ico">3</div>
    <h3>Books &amp; Sheets</h3>
    <p>After registering, choose a printed book or a downloadable sheet for every course. Sheet downloads are approved by an admin before they unlock.</p>
  </div>
</div>

<footer class="footer">
  <span>Computer Science University — Student Services Portal</span>
</footer>
<?php page_foot(); ?>
