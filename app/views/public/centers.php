<?php
$title = 'Blood banks';
// Controller should pass: $centers (array), $cities (array), $selectedCity (int|null)
$centers = $centers ?? [['name'=>'Sample Center','city'=>'Cairo','address'=>'1 Example St','contact_no'=>'0100000000','type'=>'government']];
$cities  = $cities  ?? [['id'=>1,'name'=>'Cairo']];
require __DIR__ . '/../layouts/header.php';
?>
<h1>Blood banks</h1>
<p class="hand">Find a center near you</p>

<form class="bar" method="get" action="<?= BASE_URL ?>/centers">
  <label>City
    <select name="city_id">
      <option value="">All cities</option>
      <?php foreach ($cities as $c): ?>
        <option value="<?= $c['id'] ?>" <?= ($selectedCity ?? '') == $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <button class="btn" type="submit">Filter</button>
</form>

<?php if (!$centers): ?>
  <div class="empty">No blood banks found in this city. Try another city.</div>
<?php else: ?>
<div class="table-wrap"><table>
  <tr><th>Name</th><th>City</th><th>Address</th><th>Contact</th><th>Type</th></tr>
  <?php foreach ($centers as $c): ?>
  <tr>
    <td><?= htmlspecialchars($c['name']) ?></td>
    <td><?= htmlspecialchars($c['city']) ?></td>
    <td><?= htmlspecialchars($c['address']) ?></td>
    <td><?= htmlspecialchars($c['contact_no']) ?></td>
    <td><span class="tag"><?= ucfirst($c['type']) ?></span></td>
  </tr>
  <?php endforeach; ?>
</table></div>
<?php endif; ?>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
