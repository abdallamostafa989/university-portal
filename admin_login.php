<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/ui.php';

if (current_admin()) {
    header('Location: admin_dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = trim($_POST['id'] ?? '');
    $pass = $_POST['password'] ?? '';

    $admin = q_one(
        'SELECT * FROM admins WHERE id = ? OR username = ?',
        'ss', [$id, $id]
    );

    if ($admin && verify_password($pass, $admin['password_hash'])) {
        $_SESSION['admin_id'] = $admin['id'];
        log_activity($admin['name'], 'signed in to the admin portal');
        header('Location: admin_dashboard.php');
        exit;
    }
    $error = 'Wrong admin ID or password.';
}

page_head('Admin Login', 'admin-theme');
?>
<section class="auth">
  <div class="auth-card">
    <?php brand_mark(true, true); ?>
    <h2>Admin Portal</h2>
    <p class="muted">Staff access only. Sign in with your admin ID.</p>
    <form method="post" action="admin_login.php">
      <label>Admin ID or Username
        <input name="id" type="text" placeholder="0300" autocomplete="username" required autofocus>
      </label>
      <label>Password
        <input name="password" type="password" placeholder="••••••••" autocomplete="current-password" required>
      </label>
      <?php if ($error): ?>
        <div class="error"><?= h($error) ?></div>
      <?php endif; ?>
      <button class="btn btn-admin btn-block" type="submit">Sign In</button>
    </form>
    <div class="demo-hint">
      <strong>Demo accounts</strong>
      <span>IDs <code>0300</code> / <code>0301</code> / <code>0302</code> · Password <code>Admin@0300</code> (matches the ID)</span>
    </div>
    <a class="linklike" href="index.php">← Student portal</a>
  </div>
</section>
<?php page_foot(); ?>
