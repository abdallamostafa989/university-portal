<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/ui.php';

$student = require_student();

$fees = student_fee_status($student['id']);
$feesOk = $fees['status'] === 'confirmed';
$courses = student_courses($student['id']);
$registered = count($courses) > 0;

$materials = q_all('SELECT * FROM materials WHERE student_id = ?', 's', [$student['id']]);
$chosen = count(array_filter($materials, fn($m) => $m['choice'] !== null));
$materialsDone = $registered && $chosen >= count($courses);

$done = ($feesOk ? 1 : 0) + ($registered ? 1 : 0) + ($materialsDone ? 1 : 0);
$pct = (int)round($done / 3 * 100);

$firstName = explode(' ', $student['name'])[0];

page_head('Dashboard');
student_nav($student, 'dashboard.php');
render_flash();
?>
<div class="dash">
  <div class="dash-head">
    <div>
      <h2>Welcome, <?= h($firstName) ?> 👋</h2>
      <p class="muted">ID <?= h($student['id']) ?> · <?= h($student['email']) ?></p>
    </div>
    <div class="progress-wrap">
      <div class="progress-label"><span>Semester progress</span><span><?= $pct ?>%</span></div>
      <div class="progress"><div class="progress-fill" style="width: <?= $pct ?>%"></div></div>
    </div>
  </div>

  <ol class="stepper">
    <li class="step <?= $feesOk ? 'done' : 'active' ?>"><span class="step-num">1</span><span class="step-name">Pay Fees</span></li>
    <li class="step <?= $registered ? 'done' : ($feesOk ? 'active' : 'locked') ?>"><span class="step-num">2</span><span class="step-name">Register Courses</span></li>
    <li class="step <?= $materialsDone ? 'done' : ($registered ? 'active' : 'locked') ?>"><span class="step-num">3</span><span class="step-name">Books &amp; Sheets</span></li>
  </ol>

  <div class="panel">
    <div class="panel-head"><h3>Step 1 · Tuition Fees</h3>
      <?php if ($feesOk): ?>
        <span class="chip ok">Paid ✓</span>
      <?php elseif ($fees['status'] === 'pending'): ?>
        <span class="chip warn">Waiting for confirmation</span>
      <?php else: ?>
        <span class="chip due">Due now</span>
      <?php endif; ?>
    </div>
    <?php if ($feesOk): ?>
      <div class="notice ok-box"><strong>Fees confirmed.</strong> <?= egp($fees['payment']['amount']) ?> · <?= h($fees['payment']['method']) ?> · Ref <code><?= h($fees['payment']['reference']) ?></code><br>
      <span class="muted">Confirmed by <?= h($fees['payment']['confirmed_by'] ?: 'finance') ?> on <?= fmt_time($fees['payment']['confirmed_at']) ?>.</span></div>
    <?php elseif ($fees['status'] === 'pending'): ?>
      <div class="notice warn-box"><strong>Payment sent.</strong> <?= egp($fees['payment']['amount']) ?> · Ref <code><?= h($fees['payment']['reference']) ?></code><br>
      <span class="muted">The finance office is reviewing it. Course registration unlocks as soon as an admin confirms.</span></div>
    <?php else: ?>
      <p class="muted">Your semester fees of <strong><?= egp(SEMESTER_FEE) ?></strong> are due. Pay them to unlock course registration.</p>
      <p style="margin-top:1rem"><a class="btn btn-primary" href="fees.php">Go to payment</a></p>
    <?php endif; ?>
  </div>

  <div class="panel">
    <div class="panel-head"><h3>Step 2 · Course Registration</h3>
      <?php if ($registered): ?>
        <span class="chip ok"><?= count($courses) ?> courses</span>
      <?php elseif ($feesOk): ?>
        <span class="chip due">Open</span>
      <?php else: ?>
        <span class="chip lock">Locked</span>
      <?php endif; ?>
    </div>
    <?php if ($registered): ?>
      <div class="course-grid">
        <?php foreach ($courses as $c): ?>
          <div class="course-card done">
            <div class="course-top"><span class="course-code"><?= h($c['id']) ?> · <?= (int)$c['credits'] ?> cr</span></div>
            <h4><?= h($c['name']) ?></h4>
            <p class="muted tiny"><?= h($c['doctor']) ?> · <?= h($c['schedule']) ?> · <?= h($c['hall']) ?></p>
            <span class="chip ok mini">Registered ✓</span>
          </div>
        <?php endforeach; ?>
      </div>
    <?php elseif ($feesOk): ?>
      <p class="muted">Registration is open. Pick your courses for this semester.</p>
      <p style="margin-top:1rem"><a class="btn btn-primary" href="courses.php">Register courses</a></p>
    <?php else: ?>
      <div class="notice lock-box">🔒 Finish Step 1 first — registration opens once your fees are confirmed.</div>
    <?php endif; ?>
  </div>

  <div class="panel">
    <div class="panel-head"><h3>Step 3 · Books &amp; Sheets</h3>
      <?php if (!$registered): ?>
        <span class="chip lock">Locked</span>
      <?php else: ?>
        <span class="chip <?= $materialsDone ? 'ok' : 'due' ?>"><?= $chosen ?> / <?= count($courses) ?> chosen</span>
      <?php endif; ?>
    </div>
    <?php if ($registered): ?>
      <p class="muted">Choose a printed book or a downloadable sheet for each course.</p>
      <p style="margin-top:1rem"><a class="btn btn-primary" href="books.php">Manage materials</a></p>
    <?php else: ?>
      <div class="notice lock-box">🔒 Register your courses in Step 2 and your materials show up here.</div>
    <?php endif; ?>
  </div>
</div>
<?php page_foot(); ?>
