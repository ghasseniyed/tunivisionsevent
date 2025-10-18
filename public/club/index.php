<?php require_once __DIR__.'/../../src/boot.php'; require_once __DIR__.'/../../src/auth_club.php'; require_once __DIR__.'/../../src/db.php'; $c = club_require(); ?>
<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Espace Club — Pré-event</title><link rel="stylesheet" href="/assets/css/style.css"></head>
<body><header class="site-header"><div class="container"><a class="brand" href="/foundation.php"><img src="/assets/images/logo.png" alt=""><span class="brand-name">Tunivisions Pre-Event</span></a><nav class="nav"><a href="/foundation.php#about">À propos</a><a href="/foundation.php#contact">Contact</a><a href="/club/logout.php">Se déconnecter</a><button class="theme-toggle" data-toggle-theme>🌙/☀️</button></nav></div></header>
<main class="section"><div class="container grid-2"><div class="reveal"><h1>Formulaire Pré-event</h1><form class="card" method="post" action="/club/submit.php" novalidate>
<?php csrf_field(); ?><input type="hidden" name="club_id" value="<?php echo h($c['id']); ?>">
<div class="row"><label>Nom de l’événement<input class="input" type="text" name="event_name" required maxlength="120"></label></div>
<div class="row"><label>Date<input class="input" type="date" name="event_date" required></label></div>
<div class="row grid-2"><label>Ville<input class="input" type="text" name="city" required maxlength="60"></label><label>Lieu<input class="input" type="text" name="venue" required maxlength="120"></label></div>
<div class="row grid-2"><label>Participants attendus<input class="input" type="number" name="expected_attendees" min="1" max="20000"></label><label>Budget estimé (TND)<input class="input" type="number" step="0.01" name="budget_estimate" min="0" max="1000000"></label></div>
<div class="row grid-2"><label>Responsable<input class="input" type="text" name="contact_person" required maxlength="80"></label><label>Email de contact<input class="input" type="email" name="contact_email" required maxlength="120" value="<?php echo h($c['email']); ?>"></label></div>
<div class="row"><label>Description<textarea name="description" rows="5" maxlength="2000" placeholder="Décrivez votre pré-event..."></textarea></label></div>
<button class="btn" type="submit">Soumettre</button></form></div>
<div class="card reveal"><h3>Bienvenue, <?php echo h($c['name']); ?></h3><p>Votre email club : <strong><?php echo h($c['email']); ?></strong></p><p>Après soumission, l’admin examinera votre demande. Vous recevrez un email à la validation.</p><p><a class="btn" href="/foundation.php#pre">Voir le process</a></p></div></div></main>
<script src="/assets/js/app.js"></script></body></html>
