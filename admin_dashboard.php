<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/ui.php';

$admin = require_admin();

$totalStudents = (int)(q_one('SELECT COUNT(*) AS n FROM students')['n'] ?? 0);
$pendingPayments = q_all(
    "SELECT p.*, s.name AS student_name FROM payments p JOIN students s ON s.id = p.student_id WHERE p.status = 'pending' ORDER BY p.paid_at"
);
$paid = (int)(q_one("SELECT COUNT(DISTINCT student_id) AS n FROM payments WHERE status = 'confirmed'")['n'] ?? 0);
$registered = (int)(q_one('SELECT COUNT(DISTINCT student_id) AS n FROM registrations')['n'] ?? 0);
$pendingSheets = q_all(
    "SELECT m.*, s.name AS student_name FROM materials m JOIN students s ON s.id = m.student_id WHERE m.sheet_status = 'pending' ORDER BY m.updated_at"
);
$activity = q_all('SELECT * FROM activity ORDER BY id DESC LIMIT 40');

page_head('Admin Overview', 'admin-theme');
admin_nav($admin, 'admin_dashboard.php');
render_flash();
?>
<div class="dash">
  <div class="stat-row">
    <div class="stat-card"><span class="stat-num"><?= $totalStudents ?></span><span class="stat-label">Students</span></div>
    <div class="stat-card"><span class="stat-num"><?= $paid ?></span><span class="stat-label">Fees confirmed</span></div>
    <div class="stat-card"><span class="stat-num"><?= $registered ?></span><span class="stat-label">Registered</span></div>
    <div class="stat-card"><span class="stat-num"><?= count($pendingPayments) + count($pendingSheets) ?></span><span class="stat-label">Waiting on you</span></div>
  </div>

  <div class="panel">
    <div class="panel-head"><h3>Payments waiting</h3>
      <a class="linklike" href="admin_payments.php">all payments →</a>
    </div>
    <?php if ($pendingPayments): ?>
      <table class="table">
        <thead><tr><th>Student</th><th>ID</th><th>Amount</th><th>Reference</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($pendingPayments as $p): ?>
            <tr>
              <td><?= h($p['student_name']) ?></td>
              <td><code><?= h($p['student_id']) ?></code></td>
              <td><?= egp($p['amount']) ?></td>
              <td><code><?= h($p['reference']) ?></code></td>
              <td>
                <form method="post" action="admin_payments.php" class="inline-form">
                  <input type="hidden" name="payment_id" value="<?= (int)$p['id'] ?>">
                  <button class="btn btn-primary btn-sm" name="action" value="confirm">Confirm</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p class="muted">No payments waiting.</p>
    <?php endif; ?>
  </div>

  <div class="panel">
    <div class="panel-head"><h3>Sheet requests waiting</h3>
      <a class="linklike" href="admin_sheets.php">all sheet requests →</a>
    </div>
    <?php if ($pendingSheets): ?>
      <table class="table">
        <thead><tr><th>Student</th><th>ID</th><th>Course</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($pendingSheets as $m): ?>
            <tr>
              <td><?= h($m['student_name']) ?></td>
              <td><code><?= h($m['student_id']) ?></code></td>
              <td><?= h($m['course_id']) ?></td>
              <td class="nowrap">
                <form method="post" action="admin_sheets.php" class="inline-form">
                  <input type="hidden" name="student_id" value="<?= h($m['student_id']) ?>">
                  <input type="hidden" name="course_id" value="<?= h($m['course_id']) ?>">
                  <button class="btn btn-primary btn-sm" name="action" value="approve">Approve</button>
                  <button class="btn btn-danger btn-sm" name="action" value="deny">Deny</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p class="muted">No sheet requests waiting.</p>
    <?php endif; ?>
  </div>

  <div class="panel">
    <div class="panel-head"><h3>Recent activity</h3></div>
    <?php if ($activity): ?>
      <ul class="activity">
        <?php foreach ($activity as $a): ?>
          <li><span class="muted tiny"><?= fmt_time($a['created_at']) ?></span> <strong><?= h($a['actor']) ?></strong> <?= h($a['action']) ?></li>
        <?php endforeach; ?>
      </ul>
    <?php else: ?>
      <p class="muted">Nothing yet.</p>
    <?php endif; ?>
  </div>
</div>
<?php page_foot(); ?>
