<?php $title = 'Home'; require __DIR__ . '/../layouts/header.php'; ?>
<section class="hero">
  <div>
    <h1>Blood donation<br>saves lives</h1>
    <p class="hand">Book your slot in two minutes</p>
    <p><span class="tag">Together, we're stronger</span></p>
    <p class="muted">Find a government or private blood bank near you, pick a donation type, and get a reservation number. After your final session you get a digital certificate.</p>
    <p>
      <?php if (empty($_SESSION['role'])): ?>
        <a class="btn" href="<?= BASE_URL ?>/register">Become a donor</a>
        <a class="btn ghost" href="<?= BASE_URL ?>/login">Sign in</a>
      <?php else: ?>
        <a class="btn" href="<?= BASE_URL ?>/reservations/new">Book a donation</a>
      <?php endif; ?>
    </p> </div>
    <svg class="hero-art" viewBox="0 0 520 420" role="img" aria-label="An arm giving blood, with the tube forming a heart">
  <!-- globe -->
  <circle cx="300" cy="200" r="150" fill="#fde0e6" stroke="#1c1c1c" stroke-width="3"/>
  <path d="M190 130q30-40 70-20q20 30-10 55q-40 20-60-35z" fill="#f9b8cb"/>
  <path d="M345 230q40-20 70 10q10 40-30 55q-40 0-40-65z" fill="#f9b8cb"/>
  <path d="M385 120q25-10 35 15q-10 25-35 10z" fill="#f9b8cb"/>

  <!-- hand and arm -->
  <g fill="#fff3f0" stroke="#1c1c1c" stroke-width="3" stroke-linejoin="round">
    <rect x="259" y="88" width="19" height="70" rx="9.5"/>
    <rect x="281" y="62" width="19" height="96" rx="9.5"/>
    <rect x="303" y="70" width="19" height="88" rx="9.5"/>
    <rect x="324" y="100" width="19" height="58" rx="9.5"/>
    <rect x="236" y="140" width="20" height="58" rx="10" transform="rotate(-25 246 168)"/>
  </g>
  <rect x="259" y="128" width="82" height="40" fill="#fff3f0"/>
  <path d="M255 150V420M345 150V420" stroke="#1c1c1c" stroke-width="3" fill="none"/>
  <rect x="255" y="150" width="90" height="270" fill="#fff3f0"/>
  <path d="M255 150V420M345 150V420" stroke="#1c1c1c" stroke-width="3" fill="none"/>

  <!-- needle, sparks, tube and heart loop -->
  <rect x="291" y="296" width="8" height="22" rx="3" fill="#1c1c1c"/>
  <path d="M283 288l-8-6M295 284v-9M307 288l8-6" stroke="#1c1c1c" stroke-width="2.5" stroke-linecap="round"/>
  <path d="M295 318V372Q295 395 275 395H90M90 395H0" stroke="#e8434c" stroke-width="4" fill="none" stroke-linecap="round"/>
  <path d="M90 395C60 375 55 350 72 345C82 342 90 350 90 358C90 350 98 342 108 345C125 350 120 375 90 395Z" stroke="#e8434c" stroke-width="4" fill="none" stroke-linejoin="round"/>

  <!-- small floating hearts -->
  <path d="M440 78c-10-8-12-18-5-20c4-1 5 3 5 5c0-2 1-6 5-5c7 2 5 12-5 20z" fill="none" stroke="#1c1c1c" stroke-width="2"/>
  <path d="M120 250c-8-6-10-14-4-16c3-1 4 2 4 4c0-2 1-5 4-4c6 2 4 10-4 16z" fill="none" stroke="#1c1c1c" stroke-width="2"/>
</svg>
</section>

<h2>How it works</h2>
<div class="grid">
  <div class="box"><h3>Register</h3><p class="muted">Create a donor account with your national ID and city.</p></div>
  <div class="box"><h3>Reserve</h3><p class="muted">Choose a blood bank, a donation type and a date. The system checks the waiting gap for you.</p></div>
  <div class="box"><h3>Donate</h3><p class="muted">Show your reservation number at the center.</p></div>
  <div class="box"><h3>Get certified</h3><p class="muted">Download your certificate from My reservations once the center confirms your last session.</p></div>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
