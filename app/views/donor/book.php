<?php
$title = 'Book a donation';
// Controller should pass: $centers, $types (id, name, min_gap_days, medical_precautions)
$centers = $centers ?? [['id'=>1,'name'=>'Sample Center','city'=>'Cairo']];
$types   = $types   ?? [['id'=>1,'name'=>'Whole blood','min_gap_days'=>56,'medical_precautions'=>'Eat well and drink water before donating.']];
require __DIR__ . '/../layouts/header.php';
?>
<h1>Book a donation</h1>
<p class="hand">Pick a center, a type and a date</p>

<div class="grid">
  <?php foreach ($types as $t): ?>
  <div class="box">
    <h3><?= htmlspecialchars($t['name']) ?></h3>
    <p class="muted">Wait <?= (int)$t['min_gap_days'] ?> days between donations.</p>
    <p><?= htmlspecialchars($t['medical_precautions']) ?></p>
  </div>
  <?php endforeach; ?>
</div>

<h2>Your reservation</h2>
<form class="form" method="post" action="<?= BASE_URL ?>/reservations">
  <label>Blood bank
    <select name="center_id" required>
      <?php foreach ($centers as $c): ?>
        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name'] . ' - ' . $c['city']) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label>Donation type
    <select name="donation_type_id" required>
      <?php foreach ($types as $t): ?>
        <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label>Date <input type="date" name="scheduled_date" min="<?= date('Y-m-d') ?>" required></label>
  <button class="btn" type="submit">Reserve</button>
</form>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
