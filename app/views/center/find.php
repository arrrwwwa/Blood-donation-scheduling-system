<?php
$title = 'Find a reservation';
$reservation = $reservation ?? null;
$no    = $no ?? '';
$error = $error ?? '';
require __DIR__ . '/../layouts/header.php';
?>
<h1>Find a reservation</h1>

<form class="bar" method="get" action="<?= BASE_URL ?>/center/find">
  <label>Reservation number <input name="reservation_no" value="<?= htmlspecialchars($no) ?>" required></label>
  <button class="btn" type="submit">Look up</button>
</form>

<?php if ($error): ?><div class="empty"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<?php if ($reservation): ?>
<div class="box" style="max-width:520px">
  <h3><?= htmlspecialchars($reservation['donor_name']) ?></h3>
  <p class="muted"><?= htmlspecialchars($reservation['type']) ?> &middot; <?= htmlspecialchars($reservation['scheduled_date']) ?>
    &middot; <span class="status <?= $reservation['status'] ?>"><?= ucfirst($reservation['status']) ?></span></p>
  <p>Email: <?= htmlspecialchars($reservation['donor_email']) ?><br>
     Phone: <?= htmlspecialchars($reservation['donor_phone']) ?><br>
     National ID: <?= htmlspecialchars($reservation['donor_national_id']) ?></p>

  <?php if ($reservation['status'] === 'booked'): ?>
  <form method="post" action="<?= BASE_URL ?>/center/complete">
    <input type="hidden" name="reservation_no" value="<?= htmlspecialchars($reservation['reservation_no']) ?>">
    <button class="btn" type="submit">Confirm donation completed</button>
  </form>
  <?php endif; ?>

  <?php if ($reservation['status'] === 'completed'): ?>
  <h3 style="margin-top:18px">Upload certificate</h3>
  <form class="form" method="post" action="<?= BASE_URL ?>/center/uploadCertificate" enctype="multipart/form-data">
    <input type="hidden" name="reservation_no" value="<?= htmlspecialchars($reservation['reservation_no']) ?>">
    <label>Certificate file (PDF) <input type="file" name="certificate" accept=".pdf" required></label>
    <button class="btn" type="submit">Upload to donor profile</button>
  </form>
  <?php endif; ?>
</div>
<?php endif; ?>
<?php require __DIR__ . '/../layouts/footer.php'; ?>