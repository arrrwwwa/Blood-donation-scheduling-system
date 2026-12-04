<?php
$title = "Today's donors";
$reservations = $reservations ?? [];
require __DIR__ . '/../layouts/header.php';
?>
<h1>Today's donors</h1>
<p class="hand"><?= date('l, j F Y') ?></p>

<?php if (!$reservations): ?>
  <div class="empty">No donors are booked at your center today.</div>
<?php else: ?>
<div class="table-wrap"><table>
  <tr><th>Reservation no.</th><th>Donor</th><th>Phone</th><th>Type</th><th>Status</th></tr>
  <?php foreach ($reservations as $r): ?>
  <tr>
    <td><strong><?= htmlspecialchars($r['reservation_no']) ?></strong></td>
    <td><?= htmlspecialchars($r['donor_name']) ?></td>
    <td><?= htmlspecialchars($r['donor_phone']) ?></td>
    <td><?= htmlspecialchars($r['type']) ?></td>
    <td><?= ucfirst($r['status']) ?></td>
  </tr>
  <?php endforeach; ?>
</table></div>
<?php endif; ?>

<h2>Find a reservation</h2>
<form class="bar" method="get" action="<?= BASE_URL ?>/center/find">
  <label>Reservation number <input name="reservation_no" required></label>
  <button class="btn" type="submit">Look up</button>
</form>
<?php require __DIR__ . '/../layouts/footer.php'; ?>