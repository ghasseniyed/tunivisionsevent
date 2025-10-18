<?php require_once __DIR__ . '/../src/boot.php'; ?>
<!doctype html><html lang="fr"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tunivisions Pre-Event</title>
<link rel="stylesheet" href="/assets/css/style.css"></head>
<body>
<header class="site-header"><div class="container">
  <a href="/foundation.php" class="brand"><img src="/assets/images/logo.png" alt="Tunivisions logo"><span class="brand-name">Tunivisions Pre-Event</span></a>
  <nav class="nav">
    <a href="#about">À propos</a><a href="#pre">Pré-event</a><a href="#contact">Contact</a>
    <a href="/club/login.php">Espace Club</a><a href="/admin/login.php">Admin</a>
    <button class="theme-toggle" data-toggle-theme>🌙/☀️</button>
  </nav>
</div></header>
<section class="hero"><canvas id="particles"></canvas><div class="container reveal">
  <h1>Bienvenue</h1>
  <p class="slogan" data-text="Dream Big, Work Hard, Think Tunivisions">Dream Big, Work Hard, Think Tunivisions</p>
  <p>Organisez et validez vos <strong>pré-events</strong> en toute simplicité.</p>
  <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:8px">
    <a class="btn" href="/club/login.php">Se connecter (club)</a>
    <a class="btn ghost" href="#about">Découvrir</a>
  </div>
</div></section>
<main class="section" id="about"><div class="container grid-2">
  <div class="reveal"><h2>À propos</h2><p>La Fondation Tunivisions soutient l’éducation, l’entrepreneuriat et la culture. Chaque club propose son pré-event, suit son statut et reçoit une validation officielle.</p><div class="card"><strong>Nos valeurs</strong><p>Leadership — Engagement — Innovation — Impact</p></div></div>
  <div class="card reveal"><h3>Comment participer ?</h3><ol><li>Connectez-vous à l’Espace Club</li><li>Soumettez le formulaire Pré-event</li><li>Validation par l’Admin</li><li>Réception d’un email de confirmation</li></ol><p><a class="btn" href="/club/login.php">Accéder au formulaire</a></p></div>
</div></main>
<section class="section" id="pre">
  <div class="container reveal">
    <h2>Galerie</h2>
    <p>Moments forts des clubs et initiatives locales.</p>
    <div class="gallery">
      <div class="card"><img src="/assets/images/gallery1.svg" alt="Gallery 1"></div>
      <div class="card"><img src="/assets/images/gallery2.svg" alt="Gallery 2"></div>
      <div class="card"><img src="/assets/images/gallery3.svg" alt="Gallery 3"></div>
    </div>
  </div>
</section>
<section class="section" id="pre"><div class="container reveal"><h2>Pré-event — process</h2><p>Une procédure simple, transparente et sécurisée pour tous les clubs.</p></div></section>
<section class="section" id="contact"><div class="container grid-2">
  <div class="card reveal"><h2>Contact</h2><p><strong>Téléphone :</strong> Iyed Gharsalli — <a href="tel:26696830">26696830</a></p><p><strong>Email :</strong> <a href="mailto:iyed.gharsalli@esprit.tn">iyed.gharsalli@esprit.tn</a></p></div>
  <div class="card reveal"><h3>Support</h3><p>Besoin d’aide sur la plateforme ou le processus pré-event ? Nous sommes là pour vous accompagner.</p></div>
</div></section>
<footer class="site-footer"><div class="container"><p>© <?php echo date('Y'); ?> Tunivisions Pre-Event — Dream Big, Work Hard, Think Tunivisions</p></div></footer>
<script src="/assets/js/app.js"></script></body></html>
