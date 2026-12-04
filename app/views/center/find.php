<?php
$title = 'Find a reservation';
// Controller passes: $reservation (row or null), $no, $error, $sessionsDone, $canCertify
$reservation  = $reservation  ?? null;
$no           = $no           ?? '';
$error        = $error        ?? '';
$sessionsDone = $sessionsDone ?? 0;
$canCertify   = $canCertify   ?? false;
require __DIR__ . '/../layouts/header.php';
?>
<h1>Find a reservation</h1>
<p class="hand">Look up a donor by reservation number</p>

<form class="bar" method="get" action="<?= BASE_URL ?>/center/find">
  <label>Reservation number <input name="reservation_no" value="<?= htmlspecialchars($no) ?>" required></label>
  <button class="btn" type="submit">Look up</button>
</form>

<?php if ($error): ?>
  <div class="empty"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<?php if ($reservation): ?>
<div class="box" style="max-width:520px">
  <h3><?= htmlspecialchars($reservation['donor_name']) ?></h3>
  <p class="muted"><?= htmlspecialchars($reservation['type']) ?> &middot; <?= htmlspecialchars($reservation['scheduled_date']) ?>
    &middot; <span class="status <?= htmlspecialchars($reservation['status']) ?>"><?= ucfirst(htmlspecialchars($reservation['status'])) ?></span></p>
  <p>Email: <?= htmlspecialchars($reservation['donor_email']) ?><br>
     Phone: <?= htmlspecialchars($reservation['donor_phone']) ?><br>
     National ID: <?= htmlspecialchars($reservation['donor_national_id']) ?><br>
     Completed sessions of this type: <?= (int)$sessionsDone ?> of <?= (int)$reservation['required_sessions'] ?></p>

  <?php if ($reservation['status'] === 'booked'): ?>
  <form method="post" action="<?= BASE_URL ?>/center/complete">
    <?= Csrf::field() ?>
    <input type="hidden" name="reservation_no" value="<?= htmlspecialchars($reservation['reservation_no']) ?>">
    <button class="btn" type="submit">Confirm donation completed</button>
  </form>
  <?php endif; ?>

  <?php if ($canCertify): ?>
  <h3 style="margin-top:18px">Upload certificate</h3>
  <form class="form" method="post" action="<?= BASE_URL ?>/center/uploadCertificate" enctype="multipart/form-data">
    <?= Csrf::field() ?>
    <input type="hidden" name="reservation_no" value="<?= htmlspecialchars($reservation['reservation_no']) ?>">
    <label>Certificate file (PDF, max 5 MB) <input type="file" name="certificate" accept=".pdf,application/pdf" required></label>
    <button class="btn" type="submit">Upload to donor profile</button>
  </form>
  <?php endif; ?>
</div>
<?php endif; ?>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
