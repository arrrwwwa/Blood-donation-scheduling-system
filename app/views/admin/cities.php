<?php
$title = 'Cities';
// Controller should pass: $cities (id, name)
$cities = $cities ?? [];
require __DIR__ . '/../layouts/header.php';
?>
<h1>Cities</h1>
<p class="hand">Cities appear in every city dropdown</p>

<form class="bar" method="post" action="<?= BASE_URL ?>/admin/cities/store">
  <label>City name <input name="name" required></label>
  <button class="btn" type="submit">Add city</button>
</form>

<?php if (!$cities): ?>
  <div class="empty">No cities yet. Add one to start registering centers.</div>
<?php else: ?>
<div class="table-wrap"><table>
  <tr><th>City</th><th></th></tr>
  <?php foreach ($cities as $c): ?>
  <tr>
    <td><?= htmlspecialchars($c['name']) ?></td>
    <td>
      <form method="post" action="<?= BASE_URL ?>/admin/cities/delete" onsubmit="return confirm('Delete this city?')">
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
class CitiesController extends Controller {
    public function index() {
        $this->view('public/cities');
    }
}
