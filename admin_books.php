<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/ui.php';

$admin = require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $courseId = $_POST['course_id'] ?? '';
    $kind = $_POST['kind'] ?? '';

    if (in_array($kind, ['book', 'sheet'], true) && q_one('SELECT id FROM courses WHERE id = ?', 's', [$courseId])) {
        $col = $kind === 'book' ? 'book_available' : 'sheet_available';
        q("UPDATE courses SET $col = 1 - $col WHERE id = ?", 's', [$courseId]);
        $now = q_one("SELECT $col AS v FROM courses WHERE id = ?", 's', [$courseId]);
        log_activity($admin['name'], 'turned ' . ($now['v'] ? 'on' : 'off') . ' ' . $kind . ' for ' . $courseId);
        flash(ucfirst($kind) . ' for ' . $courseId . ' is now ' . ($now['v'] ? 'available' : 'off') . '.');
    }
    header('Location: admin_books.php');
    exit;
}

$courses = q_all('SELECT * FROM courses ORDER BY id');

page_head('Books Control', 'admin-theme');
admin_nav($admin, 'admin_books.php');
render_flash();
?>
<div class="dash">
  <div class="panel">
    <div class="panel-head"><h3>Books &amp; sheets availability</h3></div>
    <p class="muted">Turn a material off and students instantly see it as unavailable on their side.</p>
    <table class="table">
      <thead><tr><th>Course</th><th>Printed book</th><th>Digital sheet</th></tr></thead>
      <tbody>
        <?php foreach ($courses as $c): ?>
          <tr>
            <td><strong><?= h($c['id']) ?></strong> · <?= h($c['name']) ?></td>
            <td>
              <form method="post" action="admin_books.php" class="inline-form">
                <input type="hidden" name="course_id" value="<?= h($c['id']) ?>">
                <input type="hidden" name="kind" value="book">
                <button class="toggle <?= $c['book_available'] ? 'on' : '' ?>" type="submit" aria-label="toggle book"><span></span></button>
                <?= $c['book_available'] ? 'Available' : 'Unavailable' ?>
              </form>
            </td>
            <td>
              <form method="post" action="admin_books.php" class="inline-form">
                <input type="hidden" name="course_id" value="<?= h($c['id']) ?>">
                <input type="hidden" name="kind" value="sheet">
                <button class="toggle <?= $c['sheet_available'] ? 'on' : '' ?>" type="submit" aria-label="toggle sheet"><span></span></button>
                <?= $c['sheet_available'] ? 'Available' : 'Off' ?>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php page_foot(); ?>
