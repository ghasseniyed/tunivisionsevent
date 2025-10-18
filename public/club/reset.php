<?php
require_once __DIR__.'/../../src/boot.php';
require_once __DIR__.'/../../src/db.php';
require_once __DIR__.'/../../src/tokens.php';

$token = $_GET['token'] ?? '';
$rec = $token ? token_find($token) : null;
$err=''; $msg='';

if (!$rec){ $err = "Lien invalide ou expiré."; }

if ($_SERVER['REQUEST_METHOD']==='POST'){
  if (!csrf_validate($_POST['csrf_token'] ?? '')) { $err='Jeton CSRF invalide'; }
  else {
    $token = $_POST['token'] ?? '';
    $rec = $token ? token_find($token) : null;
    if (!$rec){ $err = "Lien invalide ou expiré."; }
    else {
      $pwd = $_POST['password'] ?? '';
      $pwd2= $_POST['password2'] ?? '';
      if (strlen($pwd) < 6) $err = "Mot de passe trop court (min 6).";
      elseif ($pwd !== $pwd2) $err = "Les mots de passe ne correspondent pas.";
      else {
        $clubs = clubs_all();
        foreach ($clubs as &$c){
          if ($c['id'] === $rec['club_id']){
            $c['password_hash'] = password_hash($pwd, PASSWORD_BCRYPT);
          }
        } unset($c);
        clubs_save($clubs);
        token_invalidate($token);
        $msg = "Mot de passe mis à jour. Vous pouvez vous connecter.";
      }
    }
  }
}
?>
<!doctype html><html lang="fr"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Réinitialiser — Espace Club</title>
<link rel="stylesheet" href="/assets/css/style.css"></head>
<body class="auth">
<header class="site-header"><div class="container">
  <a class="brand" href="/foundation.php"><img src="/assets/images/logo.png" alt=""><span class="brand-name">Tunivisions Pre-Event</span></a>
</div></header>
<main class="section"><div class="container auth-wrap">
  <div class="auth-head"><img src="/assets/images/logo.png" alt=""><h1 class="auth-title">Réinitialiser le mot de passe</h1></div>
  <?php if($err): ?><div class="auth-alert">⚠️ <?php echo $err; ?></div><?php endif; ?>
  <?php if($msg): ?><div class="card">✅ <?php echo $msg; ?></div><p class="auth-note"><a href="/club/login.php" class="btn" style="margin-top:10px;display:inline-block">Aller à la connexion</a></p>
  <?php elseif($rec): ?>
  <form method="post" class="card auth-card">
    <?php csrf_field(); ?>
    <input type="hidden" name="token" value="<?php echo h($token); ?>">
    <div class="row"><label>Nouveau mot de passe<input class="input" type="password" name="password" required minlength="6"></label></div>
    <div class="row"><label>Confirmer le mot de passe<input class="input" type="password" name="password2" required minlength="6"></label></div>
    <div class="auth-actions"><button class="btn" type="submit">Mettre à jour</button></div>
  </form>
  <?php endif; ?>
</div></main>
<script src="/assets/js/app.js"></script>
</body></html>
