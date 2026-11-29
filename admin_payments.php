<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/ui.php';

$admin = require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'confirm') {
    $paymentId = (int)($_POST['payment_id'] ?? 0);
    $p = q_one('SELECT * FROM payments WHERE id = ?', 'i', [$paymentId]);
    if ($p && $p['status'] === 'pending') {
        q(
            "UPDATE payments SET status = 'confirmed', confirmed_at = NOW(), confirmed_by = ? WHERE id = ?",
            'si', [$admin['name'], $paymentId]
        );
        $s = q_one('SELECT * FROM students WHERE id = ?', 's', [$p['student_id']]);
        log_activity($admin['name'], "confirmed " . ($s['name'] ?? $p['student_id']) . "'s payment (" . egp($p['amount']) . ")");
        flash('Payment confirmed — ' . explode(' ', $s['name'] ?? 'the student')[0] . ' can register now.');
    }
    header('Location: admin_payments.php');
    exit;
}

$pending = q_all(
    "SELECT p.*, s.name AS student_name FROM payments p JOIN students s ON s.id = p.student_id WHERE p.status = 'pending' ORDER BY p.paid_at"
);
$confirmed = q_all(
    "SELECT p.*, s.name AS student_name FROM payments p JOIN students s ON s.id = p.student_id WHERE p.status = 'confirmed' ORDER BY p.confirmed_at DESC"
);

page_head('Payments', 'admin-theme');
admin_nav($admin, 'admin_payments.php');
render_flash();
?>
<div class="dash">
  <div class="panel">
    <div class="panel-head"><h3>Fee payments</h3>
      <span class="chip <?= $pending ? 'warn' : 'ok' ?>"><?= count($pending) ?> waiting</span>
    </div>

    <?php if ($pending): ?>
      <table class="table">
        <thead><tr><th>Student</th><th>ID</th><th>Amount</th><th>Method</th><th>Reference</th><th>Sent</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($pending as $p): ?>
            <tr>
              <td><?= h($p['student_name']) ?></td>
              <td><code><?= h($p['student_id']) ?></code></td>
              <td><?= egp($p['amount']) ?></td>
              <td><?= h($p['method']) ?></td>
              <td><code><?= h($p['reference']) ?></code></td>
              <td><?= fmt_time($p['paid_at']) ?></td>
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
      <p class="muted">No payments waiting. When a student pays, it shows up here for confirmation.</p>
    <?php endif; ?>

    <?php if ($confirmed): ?>
      <h4 class="subhead">Confirmed</h4>
      <table class="table dim">
        <tbody>
          <?php foreach ($confirmed as $p): ?>
            <tr>
              <td><?= h($p['student_name']) ?></td>
              <td><code><?= h($p['student_id']) ?></code></td>
              <td><?= egp($p['amount']) ?></td>
              <td><?= h($p['method']) ?></td>
              <td><?= fmt_time($p['confirmed_at']) ?></td>
              <td><?= h($p['confirmed_by']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>
<?php page_foot(); ?>
