<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/ui.php';

$admin = require_admin();

$students = q_all('SELECT * FROM students ORDER BY id');
$payments = q_all("SELECT student_id, status FROM payments WHERE status IN ('pending','confirmed')");
$payByStudent = [];
foreach ($payments as $p) {
    if (($payByStudent[$p['student_id']] ?? '') !== 'confirmed') {
        $payByStudent[$p['student_id']] = $p['status'];
    }
}
$regCounts = [];
foreach (q_all('SELECT student_id, COUNT(*) AS n FROM registrations GROUP BY student_id') as $r) {
    $regCounts[$r['student_id']] = (int)$r['n'];
}
$matCounts = [];
foreach (q_all("SELECT student_id, COUNT(*) AS n FROM materials WHERE choice IS NOT NULL GROUP BY student_id") as $r) {
    $matCounts[$r['student_id']] = (int)$r['n'];
}

page_head('Students', 'admin-theme');
admin_nav($admin, 'admin_students.php');
?>
<div class="dash">
  <div class="panel">
    <div class="panel-head"><h3>Student database</h3>
      <span class="chip"><?= count($students) ?> students</span>
    </div>
    <table class="table">
      <thead><tr><th>ID</th><th>Name</th><th>Username</th><th>Email</th><th>Fees</th><th>Courses</th><th>Materials</th></tr></thead>
      <tbody>
        <?php foreach ($students as $s):
          $fee = $payByStudent[$s['id']] ?? 'unpaid';
          $rc = $regCounts[$s['id']] ?? 0;
          $mc = $matCounts[$s['id']] ?? 0;
        ?>
          <tr>
            <td><code><?= h($s['id']) ?></code></td>
            <td><?= h($s['name']) ?></td>
            <td><?= h($s['username']) ?></td>
            <td><?= h($s['email']) ?></td>
            <td>
              <?php if ($fee === 'confirmed'): ?>
                <span class="chip ok mini">Paid</span>
              <?php elseif ($fee === 'pending'): ?>
                <span class="chip warn mini">Pending</span>
              <?php else: ?>
                <span class="chip lock mini">Unpaid</span>
              <?php endif; ?>
            </td>
            <td><?= $rc ? $rc . ' courses' : '—' ?></td>
            <td><?= $mc ? $mc . ' chosen' : '—' ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php page_foot(); ?>
