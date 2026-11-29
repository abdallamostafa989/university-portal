<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/ui.php';

$student = require_student();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $method = trim($_POST['method'] ?? '');
    $cardName = trim($_POST['card_name'] ?? '');
    $cardNum = preg_replace('/\s+/', '', $_POST['card_number'] ?? '');
    $expiry = trim($_POST['expiry'] ?? '');
    $cvc = trim($_POST['cvc'] ?? '');

    $allowed = ['Visa', 'Mastercard', 'Fawry', 'Wallet'];
    $existing = student_fee_status($student['id']);

    if ($existing['status'] !== 'unpaid') {
        flash('You already have a payment on file.', 'warn');
    } elseif (!in_array($method, $allowed, true) || $cardName === '' || !preg_match('/^\d{12,19}$/', $cardNum) || !preg_match('/^\d{2}\/\d{2}$/', $expiry) || !preg_match('/^\d{3,4}$/', $cvc)) {
        flash('Check the payment details and try again.', 'warn');
    } else {
        $ref = make_ref('PAY', $student['id']);
        q(
            'INSERT INTO payments (student_id, amount, method, reference, status) VALUES (?, ?, ?, ?, \'pending\')',
            'sdss', [$student['id'], SEMESTER_FEE, $method, $ref]
        );
        log_activity($student['name'], 'sent a fee payment (' . egp(SEMESTER_FEE) . ')');
        flash('Payment sent for review. The finance office will confirm it shortly.');
    }
    header('Location: fees.php');
    exit;
}

$fees = student_fee_status($student['id']);
$p = $fees['payment'];

page_head('Fees');
student_nav($student, 'fees.php');
render_flash();
?>
<div class="dash">
  <div class="panel">
    <div class="panel-head"><h3>Step 1 · Tuition Fees</h3>
      <?php if ($fees['status'] === 'confirmed'): ?>
        <span class="chip ok">Paid ✓</span>
      <?php elseif ($fees['status'] === 'pending'): ?>
        <span class="chip warn">Waiting for confirmation</span>
      <?php else: ?>
        <span class="chip due">Due now</span>
      <?php endif; ?>
    </div>

    <?php if ($fees['status'] === 'confirmed'): ?>
      <div class="notice ok-box"><strong>Fees confirmed.</strong> <?= egp($p['amount']) ?> · <?= h($p['method']) ?> · Ref <code><?= h($p['reference']) ?></code><br>
      <span class="muted">Confirmed by <?= h($p['confirmed_by'] ?: 'finance') ?> on <?= fmt_time($p['confirmed_at']) ?>.</span></div>
      <p style="margin-top:1rem"><a class="btn btn-primary" href="courses.php">Continue to course registration</a></p>

    <?php elseif ($fees['status'] === 'pending'): ?>
      <div class="notice warn-box"><strong>Payment sent.</strong> <?= egp($p['amount']) ?> · <?= h($p['method']) ?> · Ref <code><?= h($p['reference']) ?></code><br>
      <span class="muted">Sent <?= fmt_time($p['paid_at']) ?>. The finance office is reviewing it — registration unlocks when they confirm.</span></div>

    <?php else: ?>
      <div class="fee-grid">
        <div class="fee-summary">
          <div class="fee-row"><span>Fall semester tuition</span><span><?= egp(SEMESTER_FEE) ?></span></div>
          <div class="fee-row muted"><span>Lab &amp; services</span><span>Included</span></div>
          <div class="fee-row total"><span>Total due</span><span><?= egp(SEMESTER_FEE) ?></span></div>
          <p class="tiny muted">Simulation only — no real payment is processed and no real card is charged.</p>
        </div>
        <form class="fee-form" method="post" action="fees.php">
          <label>Payment method
            <select name="method">
              <option>Visa</option>
              <option>Mastercard</option>
              <option>Fawry</option>
              <option>Wallet</option>
            </select>
          </label>
          <label>Name on card
            <input name="card_name" type="text" placeholder="<?= h($student['name']) ?>" required>
          </label>
          <label>Card number
            <input name="card_number" inputmode="numeric" maxlength="19" placeholder="4242 4242 4242 4242" required>
          </label>
          <div class="fee-2col">
            <label>Expiry
              <input name="expiry" maxlength="5" placeholder="12/28" required>
            </label>
            <label>CVC
              <input name="cvc" inputmode="numeric" maxlength="4" placeholder="123" required>
            </label>
          </div>
          <button class="btn btn-primary btn-block" type="submit">Pay <?= egp(SEMESTER_FEE) ?> (demo)</button>
        </form>
      </div>
    <?php endif; ?>
  </div>
</div>
<?php page_foot(); ?>
