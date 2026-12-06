<?php
$title = 'Blood banks';
// Controller passes: $centers (array), $cities (array), $selectedCity (int)
$centers = $centers ?? [];
$cities  = $cities  ?? [];
require __DIR__ . '/../layouts/header.php';
?>
<h1>Blood banks</h1>
<p class="hand">Find a center near you</p>

<!-- Without JavaScript this form still works (normal GET request). With JavaScript, the table updates by AJAX. -->
<form class="bar" id="filterForm" method="get" action="<?= BASE_URL ?>/centers">
  <label>City
    <select name="city_id" id="citySelect">
      <option value="">All cities</option>
      <?php foreach ($cities as $c): ?>
        <option value="<?= (int)$c['id'] ?>" <?= ($selectedCity ?? 0) == $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <button class="btn" type="submit">Filter</button>
</form>

<div class="empty" id="emptyMsg" style="<?= $centers ? 'display:none' : '' ?>">No blood banks found in this city. Try another city.</div>

<div class="table-wrap" id="tableWrap" style="<?= $centers ? '' : 'display:none' ?>"><table>
  <thead><tr><th>Name</th><th>City</th><th>Address</th><th>Contact</th><th>Type</th></tr></thead>
  <tbody id="centersBody">
  <?php foreach ($centers as $c): ?>
  <tr>
    <td><?= htmlspecialchars($c['name']) ?></td>
    <td><?= htmlspecialchars($c['city']) ?></td>
    <td><?= htmlspecialchars($c['address']) ?></td>
    <td><?= htmlspecialchars($c['contact_no']) ?></td>
    <td><span class="tag"><?= ucfirst($c['type']) ?></span></td>
  </tr>
  <?php endforeach; ?>
  </tbody>
</table></div>

<script>
// AJAX: reload only the table when the city changes (no full page reload)
const select = document.getElementById('citySelect');
const body   = document.getElementById('centersBody');
const wrap   = document.getElementById('tableWrap');
const empty  = document.getElementById('emptyMsg');

function addCell(row, text) {
  const td = document.createElement('td');
  td.textContent = text;            // textContent (not innerHTML) so data can never inject HTML
  row.appendChild(td);
  return td;
}

function render(centers) {
  body.innerHTML = '';
  empty.style.display = centers.length ? 'none' : '';
  wrap.style.display  = centers.length ? '' : 'none';

  centers.forEach(c => {
    const tr = document.createElement('tr');
    addCell(tr, c.name);
    addCell(tr, c.city);
    addCell(tr, c.address);
    addCell(tr, c.contact_no);
    const typeCell = document.createElement('td');
    const tag = document.createElement('span');
    tag.className = 'tag';
    tag.textContent = c.type.charAt(0).toUpperCase() + c.type.slice(1);
    typeCell.appendChild(tag);
    tr.appendChild(typeCell);
    body.appendChild(tr);
  });
}

function loadCenters() {
  fetch('<?= BASE_URL ?>/centers/filter?city_id=' + encodeURIComponent(select.value))
    .then(response => response.json())   // JSON sent by CentersController::filter()
    .then(render)
    .catch(() => alert('Could not load the centers. Please try again.'));
}

select.addEventListener('change', loadCenters);
document.getElementById('filterForm').addEventListener('submit', e => {
  e.preventDefault();                    // stop the normal reload, use AJAX instead
  loadCenters();
});
</script>
<?php require __DIR__ . '/../layouts/footer.php'; ?>