<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/ui.php';

if (current_student()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = trim($_POST['id'] ?? '');
    $pass = $_POST['password'] ?? '';

    $st = q_one(
        'SELECT * FROM students WHERE id = ? OR username = ?',
        'ss', [$id, $id]
    );

    if ($st && verify_password($pass, $st['password_hash'])) {
        $_SESSION['student_id'] = $st['id'];
        log_activity($st['name'], 'signed in');
        header('Location: dashboard.php');
        exit;
    }
    $error = 'Wrong ID or password. Check the demo account hint below.';
}

page_head('Student Login');
?>
<section class="auth">
  <div class="auth-card">
    <?php brand_mark(false, true); ?>
    <h2>Student Login</h2>
    <p class="muted">Sign in with your student ID or username.</p>
    <form method="post" action="login.php">
      <label>Student ID or Username
        <input name="id" type="text" placeholder="2024030001 or abdalla.mostafa" autocomplete="username" required autofocus>
      </label>
      <label>Password
        <input name="password" type="password" placeholder="••••••••" autocomplete="current-password" required>
      </label>
      <?php if ($error): ?>
        <div class="error"><?= h($error) ?></div>
      <?php endif; ?>
      <button class="btn btn-primary btn-block" type="submit">Sign In</button>
    </form>
    <div class="demo-hint">
      <strong>Demo account</strong>
      <span>ID <code>2024030001</code> · Password <code>Abdalla@2024</code></span>
    </div>
    <a class="linklike" href="index.php">← Back to home</a>
  </div>
</section>
<?php page_foot(); ?>
