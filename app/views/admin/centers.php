<?php
$title = 'Manage centers';
// Controller should pass: $centers, $cities, $selectedCity, and $edit (a center row when editing, else null)
$centers = $centers ?? [];
$cities  = $cities  ?? [['id'=>1,'name'=>'Cairo']];
$edit    = $edit    ?? null;
require __DIR__ . '/../layouts/header.php';
?>
<h1>Blood bank centers</h1>
<p class="hand">Add, search, edit and remove</p>

<h2><?= $edit ? 'Edit center' : 'Add a center' ?></h2>
<form class="form" method="post" action="<?= BASE_URL ?>/admin/centers/<?= $edit ? 'update' : 'store' ?>">
  <?php if ($edit): ?><input type="hidden" name="id" value="<?= $edit['id'] ?>"><?php endif; ?>
  <label>Name <input name="name" value="<?= htmlspecialchars($edit['name'] ?? '') ?>" required></label>
  <label>City
    <select name="city_id" required>
      <?php foreach ($cities as $c): ?>
        <option value="<?= $c['id'] ?>" <?= ($edit['city_id'] ?? '') == $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label>Address <input name="address" value="<?= htmlspecialchars($edit['address'] ?? '') ?>" required></label>
  <label>Contact number <input name="contact_no" value="<?= htmlspecialchars($edit['contact_no'] ?? '') ?>" required></label>
  <label>Type
    <select name="type">
      <option value="government" <?= ($edit['type'] ?? '') === 'government' ? 'selected' : '' ?>>Government</option>
      <option value="private" <?= ($edit['type'] ?? '') === 'private' ? 'selected' : '' ?>>Private</option>
    </select>
  </label>
  <?php if (!$edit): ?>
    <label>Login username <input name="username" required></label>
    <label>Login password <input type="password" name="password" minlength="6" required></label>
  <?php endif; ?>
  <div><button class="btn" type="submit"><?= $edit ? 'Save changes' : 'Add center' ?></button>
  <?php if ($edit): ?><a class="btn ghost" href="<?= BASE_URL ?>/admin/centers">Cancel</a><?php endif; ?></div>
</form>

<h2>Search by city</h2>
<form class="bar" method="get" action="<?= BASE_URL ?>/admin/centers">
  <label>City
    <select name="city_id">
      <option value="">All cities</option>
      <?php foreach ($cities as $c): ?>
        <option value="<?= $c['id'] ?>" <?= ($selectedCity ?? '') == $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <button class="btn" type="submit">Search</button>
</form>

<?php if (!$centers): ?>
  <div class="empty">No centers found. Add one above.</div>
<?php else: ?>
<div class="table-wrap"><table>
  <tr><th>Name</th><th>City</th><th>Address</th><th>Contact</th><th>Type</th><th></th></tr>
  <?php foreach ($centers as $c): ?>
  <tr>
    <td><?= htmlspecialchars($c['name']) ?></td><td><?= htmlspecialchars($c['city']) ?></td>
    <td><?= htmlspecialchars($c['address']) ?></td><td><?= htmlspecialchars($c['contact_no']) ?></td>
    <td><?= ucfirst($c['type']) ?></td>
    <td style="display:flex;gap:6px">
      <a class="btn small" href="<?= BASE_URL ?>/admin/centers?edit=<?= $c['id'] ?>">Edit</a>
      <form method="post" action="<?= BASE_URL ?>/admin/centers/delete" onsubmit="return confirm('Delete this center?')">
        <input type="hidden" name="id" value="<?= $c['id'] ?>"><button class="btn small danger">Delete</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table></div>
<?php endif; ?>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
<?php
// app/controllers/Centers.php
class CenterController extends Controller {
    public function index() {
        $this->view('public/centers');
    }
}