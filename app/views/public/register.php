<?php
$title = 'Register';
// Controller should pass: $cities (array of ['id','name'])
$cities = $cities ?? [['id'=>1,'name'=>'Cairo']];
require __DIR__ . '/../layouts/header.php';
?>
<h1>Become a donor</h1>
<p class="hand">It takes one minute</p>
<form class="form" method="post" action="<?= BASE_URL ?>/register/store">
  <label>Full name <input name="name" required></label>
  <label>City
    <select name="city_id" required>
      <option value="">Choose your city</option>
      <?php foreach ($cities as $c): ?>
        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label>Email <input type="email" name="email" required autocomplete="email"></label>
  <label>Phone number <input type="tel" name="phone" required></label>
  <label>National ID <input name="national_id" required inputmode="numeric" pattern="[0-9]{14}" title="14 digits"></label>
  <label>Password <input type="password" name="password" minlength="6" required autocomplete="new-password"></label>
  <button class="btn" type="submit">Create account</button>
  <p class="muted">Already registered? <a href="<?= BASE_URL ?>/login">Sign in</a></p>
</form>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
