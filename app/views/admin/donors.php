<?php
$title = 'Registered donors';
// Controller should pass: $donors (name, email, phone, national_id, city), $q (search text)
$donors = $donors ?? [];
require __DIR__ . '/../layouts/header.php';
?>
<h1>Registered donors</h1>
<p class="hand"><?= count($donors) ?> donors on the system</p>

<form class="bar" method="get" action="<?= BASE_URL ?>/admin/donors">
  <label>Search by name or national ID <input name="q" value="<?= htmlspecialchars($q ?? '') ?>"></label>
  <button class="btn" type="submit">Search</button>
</form>

<?php if (!$donors): ?>
  <div class="empty">No donors found.</div>
<?php else: ?>
<div class="table-wrap"><table>
  <tr><th>Name</th><th>City</th><th>Email</th><th>Phone</th><th>National ID</th></tr>
  <?php foreach ($donors as $d): ?>
  <tr>
    <td><?= htmlspecialchars($d['name']) ?></td><td><?= htmlspecialchars($d['city']) ?></td>
    <td><?= htmlspecialchars($d['email']) ?></td><td><?= htmlspecialchars($d['phone']) ?></td>
    <td><?= htmlspecialchars($d['national_id']) ?></td>
  </tr>
  <?php endforeach; ?>
</table></div>
<?php endif; ?>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
<?php
// app/controllers/Centers.php
class DonorsController extends Controller {
    public function index() {
        $this->view('public/donors');
    }
}
