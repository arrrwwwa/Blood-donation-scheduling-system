<?php
// Set $title in each view before including this file.
$role  = $_SESSION['role'] ?? null;   // 'donor' | 'admin' | 'center' | null
$title = $title ?? 'Blood Donation';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($title) ?> | LifeDrop</title>
<link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🩸</text></svg>">
<link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600&family=Outfit:wght@400;600;800&display=swap" rel="stylesheet">
<?php
$cssPath = (defined('BASE_URL') && BASE_URL !== '')
    ? rtrim(BASE_URL, '/') . '/css/style.css'
    : '../css/style.css';
?>
<link rel="stylesheet" href="<?= htmlspecialchars($cssPath, ENT_QUOTES, 'UTF-8') ?>?v=2">
</head>
<body>
<div class="frame">
<nav class="nav">
  <a class="logo" href="<?= BASE_URL ?>/">LifeDrop</a>
  <div class="links">
    <a href="<?= BASE_URL ?>/">Home</a>
    <a href="<?= BASE_URL ?>/centers">Blood banks</a>
    <?php if ($role === 'donor'): ?>
      <a href="<?= BASE_URL ?>/reservations/new">Book a donation</a>
      <a href="<?= BASE_URL ?>/reservations">My reservations</a>
    <?php elseif ($role === 'admin'): ?>
      <a href="<?= BASE_URL ?>/admin/cities">Cities</a>
      <a href="<?= BASE_URL ?>/admin/centers">Centers</a>
      <a href="<?= BASE_URL ?>/admin/types">Donation types</a>
      <a href="<?= BASE_URL ?>/admin/donors">Donors</a>
    <?php elseif ($role === 'center'): ?>
      <a href="<?= BASE_URL ?>/center/today">Today's donors</a>
      <a href="<?= BASE_URL ?>/center/find">Find reservation</a>
    <?php endif; ?>
  </div>
  <?php if ($role): ?>
    <a class="btn-nav" href="<?= BASE_URL ?>/logout">Sign out</a>
  <?php else: ?>
    <a href="<?= BASE_URL ?>/register">Register</a>
    <a class="btn-nav" href="<?= BASE_URL ?>/login">Sign in</a>
  <?php endif; ?>
</nav>
<main class="card">
<?php if (!empty($_SESSION['flash'])): ?>
  <div class="flash <?= $_SESSION['flash']['type'] ?? '' ?>"><?= htmlspecialchars($_SESSION['flash']['msg']) ?></div>
  <?php unset($_SESSION['flash']); ?>
<?php endif; ?>
