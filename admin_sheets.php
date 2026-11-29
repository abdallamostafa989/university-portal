<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/ui.php';

$admin = require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentId = $_POST['student_id'] ?? '';
    $courseId = $_POST['course_id'] ?? '';
    $action = $_POST['action'] ?? '';

    $m = q_one(
        'SELECT * FROM materials WHERE student_id = ? AND course_id = ?',
        'ss', [$studentId, $courseId]
    );

    if ($m && $m['sheet_status'] === 'pending' && in_array($action, ['approve', 'deny'], true)) {
        $newStatus = $action === 'approve' ? 'approved' : 'denied';
        q(
            'UPDATE materials SET sheet_status = ?, sheet_decided_by = ? WHERE student_id = ? AND course_id = ?',
            'ssss', [$newStatus, $admin['name'], $studentId, $courseId]
        );
        $s = q_one('SELECT * FROM students WHERE id = ?', 's', [$studentId]);
        log_activity($admin['name'], ($action === 'approve' ? 'approved' : 'denied') . ' the ' . $courseId . ' sheet for ' . ($s['name'] ?? $studentId));
        flash($action === 'approve' ? 'Sheet approved.' : 'Sheet denied.');
    }
    header('Location: admin_sheets.php');
    exit;
}

$pending = q_all(
    "SELECT m.*, s.name AS student_name FROM materials m JOIN students s ON s.id = m.student_id WHERE m.sheet_status = 'pending' ORDER BY m.updated_at"
);
$decided = q_all(
    "SELECT m.*, s.name AS student_name FROM materials m JOIN students s ON s.id = m.student_id WHERE m.sheet_status IN ('approved','denied') ORDER BY m.updated_at DESC"
);

page_head('Sheet Approvals', 'admin-theme');
admin_nav($admin, 'admin_sheets.php');
render_flash();
?>
<div class="dash">
  <div class="panel">
    <div class="panel-head"><h3>Sheet download requests</h3>
      <span class="chip <?= $pending ? 'warn' : 'ok' ?>"><?= count($pending) ?> waiting</span>
    </div>

    <?php if ($pending): ?>
      <table class="table">
        <thead><tr><th>Student</th><th>ID</th><th>Course</th><th>Requested</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($pending as $m): ?>
            <tr>
              <td><?= h($m['student_name']) ?></td>
              <td><code><?= h($m['student_id']) ?></code></td>
              <td><?= h($m['course_id']) ?></td>
              <td><?= fmt_time($m['updated_at']) ?></td>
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

    <?php if ($decided): ?>
      <h4 class="subhead">Decided</h4>
      <table class="table dim">
        <tbody>
          <?php foreach ($decided as $m): ?>
            <tr>
              <td><?= h($m['student_name']) ?></td>
              <td><?= h($m['course_id']) ?></td>
              <td>
                <?php if ($m['sheet_status'] === 'approved'): ?>
                  <span class="chip ok mini">Approved</span>
                <?php else: ?>
                  <span class="chip bad mini">Denied</span>
                <?php endif; ?>
              </td>
              <td><?= h($m['sheet_decided_by']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>
<?php page_foot(); ?>
