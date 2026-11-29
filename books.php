<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/ui.php';

$student = require_student();

if (!is_registered($student['id'])) {
    flash('Register your courses first — materials unlock after Step 2.', 'warn');
    header('Location: courses.php');
    exit;
}

$courses = student_courses($student['id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $courseId = $_POST['course_id'] ?? '';
    $action = $_POST['action'] ?? '';

    $mine = array_column($courses, 'id');
    if (!in_array($courseId, $mine, true)) {
        flash('That course is not on your registration.', 'warn');
        header('Location: books.php');
        exit;
    }

    $course = q_one('SELECT * FROM courses WHERE id = ?', 's', [$courseId]);
    q(
        'INSERT INTO materials (student_id, course_id) VALUES (?, ?) ON DUPLICATE KEY UPDATE student_id = student_id',
        'ss', [$student['id'], $courseId]
    );

    if ($action === 'book') {
        if (!$course['book_available']) {
            flash('The printed book for ' . $courseId . ' is unavailable right now.', 'warn');
        } else {
            q(
                "UPDATE materials SET choice = 'book', book_status = 'reserved', sheet_status = 'none', sheet_decided_by = NULL WHERE student_id = ? AND course_id = ?",
                'ss', [$student['id'], $courseId]
            );
            log_activity($student['name'], 'reserved the printed book for ' . $courseId);
            flash('Book reserved for ' . $course['name'] . ' — pick it up at the library.');
        }
    } elseif ($action === 'sheet') {
        if (!$course['sheet_available']) {
            flash('Sheets for ' . $courseId . ' are turned off right now.', 'warn');
        } else {
            q(
                "UPDATE materials SET choice = 'sheet', book_status = 'none', sheet_status = IF(sheet_status = 'approved', 'approved', 'pending') WHERE student_id = ? AND course_id = ?",
                'ss', [$student['id'], $courseId]
            );
            log_activity($student['name'], 'requested the sheet for ' . $courseId);
            flash('Sheet requested — an admin will approve the download.');
        }
    } elseif ($action === 'reset') {
        q(
            "UPDATE materials SET choice = NULL, book_status = 'none', sheet_status = 'none', sheet_decided_by = NULL WHERE student_id = ? AND course_id = ?",
            'ss', [$student['id'], $courseId]
        );
        flash('Choice cleared for ' . $course['name'] . '.');
    }

    header('Location: books.php');
    exit;
}

$materials = [];
foreach (q_all('SELECT * FROM materials WHERE student_id = ?', 's', [$student['id']]) as $m) {
    $materials[$m['course_id']] = $m;
}
$chosen = count(array_filter($materials, fn($m) => $m['choice'] !== null));

page_head('Books & Sheets');
student_nav($student, 'books.php');
render_flash();
?>
<div class="dash">
  <div class="panel">
    <div class="panel-head"><h3>Step 3 · Books &amp; Sheets</h3>
      <span class="chip <?= $chosen === count($courses) ? 'ok' : 'due' ?>"><?= $chosen ?> / <?= count($courses) ?> chosen</span>
    </div>
    <p class="muted">For every course choose a printed <strong>book</strong> (library pickup) or a downloadable <strong>sheet</strong> (an admin approves the download first).</p>

    <div class="book-grid">
      <?php foreach ($courses as $c):
        $m = $materials[$c['id']] ?? ['choice' => null, 'book_status' => 'none', 'sheet_status' => 'none'];
      ?>
        <div class="book-card">
          <div class="course-top"><span class="course-code"><?= h($c['id']) ?></span></div>
          <h4><?= h($c['name']) ?></h4>
          <div class="book-status">
            <?php if ($m['choice'] === 'book'): ?>
              <span class="chip ok mini">Book reserved ✓ pickup at the library</span>
            <?php elseif ($m['choice'] === 'sheet' && $m['sheet_status'] === 'pending'): ?>
              <span class="chip warn mini">Sheet requested — waiting for admin</span>
            <?php elseif ($m['choice'] === 'sheet' && $m['sheet_status'] === 'approved'): ?>
              <span class="chip ok mini">Sheet approved</span>
            <?php elseif ($m['choice'] === 'sheet' && $m['sheet_status'] === 'denied'): ?>
              <span class="chip bad mini">Sheet request denied — ask the library</span>
            <?php endif; ?>
          </div>
          <div class="book-actions">
            <?php if ($m['choice'] === 'sheet' && $m['sheet_status'] === 'approved'): ?>
              <a class="btn btn-primary btn-sm" href="sheet.php?course=<?= urlencode($c['id']) ?>">Download sheet</a>
              <form method="post" action="books.php" class="inline-form">
                <input type="hidden" name="course_id" value="<?= h($c['id']) ?>">
                <button class="linklike" name="action" value="reset">change choice</button>
              </form>
            <?php elseif ($m['choice']): ?>
              <form method="post" action="books.php" class="inline-form">
                <input type="hidden" name="course_id" value="<?= h($c['id']) ?>">
                <button class="linklike" name="action" value="reset">change choice</button>
              </form>
            <?php else: ?>
              <form method="post" action="books.php" class="inline-form">
                <input type="hidden" name="course_id" value="<?= h($c['id']) ?>">
                <button class="btn btn-primary btn-sm" name="action" value="book" <?= $c['book_available'] ? '' : 'disabled' ?>>
                  <?= $c['book_available'] ? 'Reserve book' : 'Book unavailable' ?>
                </button>
                <button class="btn btn-ghost btn-sm" name="action" value="sheet" <?= $c['sheet_available'] ? '' : 'disabled' ?>>
                  <?= $c['sheet_available'] ? 'Request sheet' : 'Sheets off' ?>
                </button>
              </form>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php page_foot(); ?>
