<?php
$title = 'Admin dashboard';
require __DIR__ . '/../layouts/header.php';
?>
<h1>Admin dashboard</h1>
<p class="hand">Welcome, <?= htmlspecialchars($_SESSION['name'] ?? '') ?></p>

<div class="grid">
  <div class="box"><h3>Cities</h3><p class="muted">Add, rename and remove cities.</p>
    <a class="btn small" href="<?= BASE_URL ?>/admin/cities">Manage cities</a></div>
  <div class="box"><h3>Blood bank centers</h3><p class="muted">Add centers with their login, search by city, edit or delete.</p>
    <a class="btn small" href="<?= BASE_URL ?>/admin/centers">Manage centers</a></div>
  <div class="box"><h3>Donation types</h3><p class="muted">Set the waiting gap, sessions needed and precautions.</p>
    <a class="btn small" href="<?= BASE_URL ?>/admin/types">Manage types</a></div>
  <div class="box"><h3>Donors</h3><p class="muted">See every registered donor.</p>
    <a class="btn small" href="<?= BASE_URL ?>/admin/donors">View donors</a></div>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
