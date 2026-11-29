<?php
$title = "Today's donors";
// Controller should pass: $today (reservation_no, donor_name, phone, type, id),
// $found (a reservation row after lookup, or null), $canCertify (bool: final session reached)
$today      = $today ?? [];
$found      = $found ?? null;
$canCertify = $canCertify ?? false;
require __DIR__ . '/../layouts/header.php';
?>
<h1>Today's donors</h1>
<p class="hand"><?= date('l, j F Y') ?></p>

<?php if (!$today): ?>
  <div class="empty">No donors are booked at your center today.</div>
<?php else: ?>
<div class="table-wrap"><table>
  <tr><th>Reservation no.</th><th>Donor</th><th>Phone</th><th>Type</th></tr>
  <?php foreach ($today as $r): ?>
  <tr>
    <td><strong><?= htmlspecialchars($r['reservation_no']) ?></strong></td>
    <td><?= htmlspecialchars($r['donor_name']) ?></td>
    <td><?= htmlspecialchars($r['phone']) ?></td>
    <td><?= htmlspecialchars($r['type']) ?></td>
  </tr>
  <?php endforeach; ?>
</table></div>
<?php endif; ?>

<h2>Find a reservation</h2>
<form class="bar" method="get" action="<?= BASE_URL ?>/center/today">
  <label>Reservation number <input name="reservation_no" required></label>
  <button class="btn" type="submit">Look up</button>
</form>

<?php if ($found): ?>
<div class="box" style="max-width:520px">
  <h3><?= htmlspecialchars($found['donor_name']) ?></h3>
  <p class="muted"><?= htmlspecialchars($found['type']) ?> &middot; <?= htmlspecialchars($found['scheduled_date']) ?>
    &middot; <span class="status <?= $found['status'] ?>"><?= ucfirst($found['status']) ?></span></p>
  <p>Phone: <?= htmlspecialchars($found['phone']) ?><br>National ID: <?= htmlspecialchars($found['national_id']) ?></p>

  <?php if ($found['status'] === 'booked'): ?>
  <form method="post" action="<?= BASE_URL ?>/center/confirm">
    <input type="hidden" name="id" value="<?= $found['id'] ?>">
    <button class="btn" type="submit">Confirm donation completed</button>
  </form>
  <?php endif; ?>

  <?php if ($canCertify): ?>
  <h3 style="margin-top:18px">Upload certificate</h3>
  <form class="form" method="post" action="<?= BASE_URL ?>/center/certificate" enctype="multipart/form-data">
    <input type="hidden" name="donor_id" value="<?= $found['donor_id'] ?>">
    <input type="hidden" name="donation_type_id" value="<?= $found['donation_type_id'] ?>">
    <label>Certificate file (PDF or image) <input type="file" name="certificate" accept=".pdf,.png,.jpg,.jpeg" required></label>
    <button class="btn" type="submit">Upload to donor profile</button>
  </form>
  <?php endif; ?>
</div>
<?php endif; ?>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
