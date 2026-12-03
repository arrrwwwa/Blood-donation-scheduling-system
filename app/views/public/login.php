<?php $title = 'Sign in'; require __DIR__ . '/../layouts/header.php'; ?>
<h1>Sign in</h1>
<p class="hand">Welcome back</p>
<!-- Donors and admins sign in with email; centers with the username the admin gave them. -->
<form class="form" method="post" action="<?= BASE_URL ?>/login/submit">
  <label>Email or username
    <input name="login" required autocomplete="username">
  </label>
  <label>Password
    <input type="password" name="password" required autocomplete="current-password">
  </label>
  <button class="btn" type="submit">Sign in</button>
  <p class="muted">New donor? <a href="<?= BASE_URL ?>/register">Create an account</a></p>
</form>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
