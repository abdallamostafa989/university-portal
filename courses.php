<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/ui.php';

$student = require_student();

if (!fees_confirmed($student['id'])) {
    flash('Pay your fees first — registration unlocks after the payment is confirmed.', 'warn');
    header('Location: fees.php');
    exit;
}

$registered = is_registered($student['id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $picked = $_POST['courses'] ?? [];
    if (!is_array($picked)) $picked = [];

    $valid = array_column(q_all('SELECT id FROM courses'), 'id');
    $picked = array_values(array_intersect($picked, $valid));

    if ($registered) {
        flash('You are already registered for this semester.', 'warn');
    } elseif (!$picked) {
        flash('Pick at least one course.', 'warn');
    } else {
        foreach ($picked as $cid) {
            q('INSERT INTO registrations (student_id, course_id) VALUES (?, ?)', 'ss', [$student['id'], $cid]);
        }
        log_activity($student['name'], 'registered ' . count($picked) . ' course(s)');
        flash('Registered — books & sheets unlocked.');
    }
    header('Location: courses.php');
    exit;
}

$allCourses = q_all('SELECT * FROM courses ORDER BY id');
$myCourses = student_courses($student['id']);

page_head('Courses');
student_nav($student, 'courses.php');
render_flash();
?>
<div class="dash">
  <div class="panel">
    <div class="panel-head"><h3>Step 2 · Course Registration</h3>
      <?php if ($registered): ?>
        <span class="chip ok"><?= count($myCourses) ?> courses</span>
      <?php else: ?>
        <span class="chip due">Open</span>
      <?php endif; ?>
    </div>

    <?php if ($registered): ?>
      <div class="course-grid">
        <?php foreach ($myCourses as $c): ?>
          <div class="course-card done">
            <div class="course-top"><span class="course-code"><?= h($c['id']) ?> · <?= (int)$c['credits'] ?> cr</span></div>
            <h4><?= h($c['name']) ?></h4>
            <p class="muted tiny"><?= h($c['doctor']) ?> · <?= h($c['schedule']) ?> · <?= h($c['hall']) ?></p>
            <span class="chip ok mini">Registered ✓</span>
          </div>
        <?php endforeach; ?>
      </div>
      <p><a class="btn btn-primary" href="books.php">Continue to books &amp; sheets</a></p>
    <?php else: ?>
      <p class="muted">Pick the courses you want this semester, then confirm. This unlocks your books and sheets.</p>
      <form method="post" action="courses.php">
        <div class="course-grid">
          <?php foreach ($allCourses as $c): ?>
            <label class="course-card pick">
              <input type="checkbox" name="courses[]" value="<?= h($c['id']) ?>" checked>
              <div class="course-top"><span class="course-code"><?= h($c['id']) ?> · <?= (int)$c['credits'] ?> cr</span></div>
              <h4><?= h($c['name']) ?></h4>
              <p class="muted tiny"><?= h($c['doctor']) ?></p>
              <p class="muted tiny"><?= h($c['schedule']) ?> · <?= h($c['hall']) ?></p>
            </label>
          <?php endforeach; ?>
        </div>
        <button class="btn btn-primary" type="submit">Confirm registration</button>
      </form>
    <?php endif; ?>
  </div>
</div>
<?php page_foot(); ?>
