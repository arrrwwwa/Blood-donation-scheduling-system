<?php
$title = 'My reservations';
// Controller should pass: $reservations (reservation_no, center, type, scheduled_date, status), $certificates (type, file_path)
$reservations = $reservations ?? [];
$certificates = $certificates ?? [];
require __DIR__ . '/../layouts/header.php';
?>
<h1>My reservations</h1>
<p class="hand">Keep your reservation number handy</p>

<?php if (!$reservations): ?>
  <div class="empty">You have no reservations yet. <a href="<?= BASE_URL ?>/reservations/new">Book your first donation</a>.</div>
<?php else: ?>
<div class="table-wrap"><table>
  <tr><th>Reservation no.</th><th>Blood bank</th><th>Type</th><th>Date</th><th>Status</th><th></th></tr>
  <?php foreach ($reservations as $r): ?>
  <tr>
    <td><strong><?= htmlspecialchars($r['reservation_no']) ?></strong></td>
    <td><?= htmlspecialchars($r['center']) ?></td>
    <td><?= htmlspecialchars($r['type']) ?></td>
    <td><?= htmlspecialchars($r['scheduled_date']) ?></td>
    <td><span class="status <?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span></td>
    <td>
      <?php if ($r['status'] === 'booked'): ?>
      <form method="post" action="<?= BASE_URL ?>/donor/cancel" onsubmit="return confirm('Cancel this reservation?')">
    <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
    <button class="btn small danger">Cancel</button>
    </form>  <!-- Cancel button only shows for booked reservations -->
      <?php endif; ?>
    </td>
  </tr>
  <?php endforeach; ?>
</table></div>
<?php endif; ?>

<h2>My certificates</h2>
<?php if (!$certificates): ?>
  <div class="empty">Your certificate appears here after the center confirms your final session.</div>
<?php else: ?>
  <div class="grid">
  <?php foreach ($certificates as $c): ?>
   <div class="box"><h3>Donation certificate</h3>
  <p class="muted"><?= htmlspecialchars($c['center']) ?> &middot; <?= htmlspecialchars($c['issued_at']) ?></p>
      <a class="btn small" href="<?= BASE_URL ?>/<?= htmlspecialchars($c['file_path']) ?>" download>Download certificate</a></div>
  <?php endforeach; ?>
  </div>
<?php endif; ?>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
