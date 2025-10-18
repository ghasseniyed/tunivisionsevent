<?php require_once __DIR__.'/../../src/boot.php'; require_once __DIR__.'/../../src/auth_admin.php'; ?>
<?php $err=''; $locked=false; if ($_SERVER['REQUEST_METHOD']==='POST'){ if (!csrf_validate($_POST['csrf_token'] ?? '')) $err='CSRF invalide'; else { $u=clean($_POST['username']??''); $p=$_POST['password']??''; $res = admin_login($u,$p); if ($res===true){ header('Location:/admin/index.php'); exit; } if ($res==='locked'){ $locked=true; $err='Trop de tentatives. Réessayez dans 5 minutes.'; } else { $err='Identifiants invalides'; } } } ?>
<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Admin — Tunivisions Pre-Event</title><link rel="stylesheet" href="/assets/css/style.css"></head>
<body class="auth"><header class="site-header"><div class="container"><a class="brand" href="/foundation.php"><img src="/assets/images/logo.png" alt=""><span class="brand-name">Tunivisions Pre-Event</span></a><nav class="nav"><a href="/foundation.php#about">À propos</a><button class="theme-toggle" data-toggle-theme>🌙/☀️</button></nav></div></header>
<main class="section"><div class="container" class="auth-wrap"><div class="auth-head"><img src="/assets/images/logo.png" alt=""><h1 class="auth-title">Connexion Admin</h1></div><?php if($err): ?><div class="card" class="auth-alert">⚠️ <?php echo h($err); ?></div><?php endif; ?>
<form class="card auth-card" method="post" <?php if($locked) echo 'style="opacity:.6;pointer-events:none"'; ?>><?php csrf_field(); ?>
<div class="row"><label>Utilisateur<input class="input" type="text" name="username" required></label></div>
<div class="row"><label>Mot de passe<input class="input" type="password" name="password" required></label></div>
<div class="auth-actions"><button class="btn" type="submit">Se connecter</button></form></div></main>
<script src="/assets/js/app.js"></script></body></html>
