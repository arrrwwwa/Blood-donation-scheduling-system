<?php
$title = 'Donation types';
// Controller should pass: $types (id, name, min_gap_days, medical_precautions, required_sessions), $edit (row or null)
$types = $types ?? [];
$edit  = $edit  ?? null;
require __DIR__ . '/../layouts/header.php';
?>
<h1>Donation types</h1>
<p class="hand">Set the waiting gap and precautions</p>

<h2><?= $edit ? 'Edit donation type' : 'Add a donation type' ?></h2>
<form class="form" method="post" action="<?= BASE_URL ?>/admin/donation-types/<?= $edit ? 'update' : 'store' ?>">
  <?php if ($edit): ?><input type="hidden" name="id" value="<?= $edit['id'] ?>"><?php endif; ?>
  <label>Name <input name="name" value="<?= htmlspecialchars($edit['name'] ?? '') ?>" required></label>
  <label>Minimum gap between donations (days)
    <input type="number" name="min_gap_days" min="0" value="<?= (int)($edit['min_gap_days'] ?? 56) ?>" required></label>
  <label>Sessions needed for a certificate
    <input type="number" name="required_sessions" min="1" value="<?= (int)($edit['required_sessions'] ?? 1) ?>" required></label>
  <label>Medical precautions
    <textarea name="medical_precautions" rows="3" required><?= htmlspecialchars($edit['medical_precautions'] ?? '') ?></textarea></label>
  <div><button class="btn" type="submit"><?= $edit ? 'Save changes' : 'Add type' ?></button>
  <?php if ($edit): ?><a class="btn ghost" href="<?= BASE_URL ?>/admin/donation-types">Cancel</a><?php endif; ?></div>
</form>

<h2>All types</h2>
<?php if (!$types): ?>
  <div class="empty">No donation types yet. Add the first one above.</div>
<?php else: ?>
<div class="table-wrap"><table>
  <tr><th>Name</th><th>Gap (days)</th><th>Sessions</th><th>Precautions</th><th></th></tr>
  <?php foreach ($types as $t): ?>
  <tr>
    <td><?= htmlspecialchars($t['name']) ?></td><td><?= (int)$t['min_gap_days'] ?></td>
    <td><?= (int)$t['required_sessions'] ?></td><td><?= htmlspecialchars($t['medical_precautions']) ?></td>
    <td style="display:flex;gap:6px">
      <a class="btn small" href="<?= BASE_URL ?>/admin/donation-types?edit=<?= $t['id'] ?>">Edit</a>
      <form method="post" action="<?= BASE_URL ?>/admin/donation-types/delete" onsubmit="return confirm('Delete this type?')">
        <input type="hidden" name="id" value="<?= $t['id'] ?>"><button class="btn small danger">Delete</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table></div>
<?php endif; ?>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
<?php
// app/controllers/Centers.php
class Controller extends Controller {
    public function index() {
        $this->view('public/donation_types');
    }
}