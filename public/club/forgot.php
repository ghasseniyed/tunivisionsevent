<?php
require_once __DIR__.'/../../src/boot.php';
require_once __DIR__.'/../../src/db.php';
require_once __DIR__.'/../../src/tokens.php';
require_once __DIR__.'/../../src/mailer.php';

$msg=''; $err='';

if ($_SERVER['REQUEST_METHOD']==='POST'){
  if (!csrf_validate($_POST['csrf_token'] ?? '')) { $err='Jeton CSRF invalide'; }
  else {
    $identifier = clean($_POST['identifier'] ?? '');
    $clubs = clubs_all();
    $club = null;
    foreach ($clubs as $c){
      if (strcasecmp($c['username'] ?? '', $identifier)===0 || strcasecmp($c['email'] ?? '', $identifier)===0){
        $club = $c; break;
      }
    }
    if (!$club){ $err = "Utilisateur introuvable"; }
    else {
      $token = token_create($club['id']);
      $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off') ? 'https' : 'http';
      $host = $_SERVER['HTTP_HOST'] ?? 'localhost:8000';
      $link = $scheme . '://' . $host . '/club/reset.php?token=' . urlencode($token);

      $subject = "Réinitialisation du mot de passe — Tunivisions Pre-Event";
      $html = "<div style='font-family:Poppins,Arial;line-height:1.5'>
        <h2 style='color:#E2003B;margin:0 0 8px'>Réinitialisation du mot de passe</h2>
        <p>Bonjour <strong>".h($club['name'])."</strong>,</p>
        <p>Vous avez demandé à réinitialiser votre mot de passe. Cliquez sur ce lien (valide 1 heure) :</p>
        <p><a href='".h($link)."' style='color:#E2003B'>".h($link)."</a></p>
        <p>Si vous n'êtes pas à l'origine de cette demande, ignorez cet email.</p>
      </div>";
      if (send_mail($club['email'], $subject, $html, null)){
        $msg = "Un email avec un lien de réinitialisation a été envoyé à <strong>".h($club['email'])."</strong>.";
      } else {
        $err = "Impossible d'envoyer l'email. Vérifiez la configuration SMTP.";
      }
    }
  }
}
?>
<!doctype html><html lang="fr"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Mot de passe oublié — Espace Club</title>
<link rel="stylesheet" href="/assets/css/style.css">
</head><body class="auth">
<header class="site-header"><div class="container">
  <a class="brand" href="/foundation.php"><img src="/assets/images/logo.png" alt=""><span class="brand-name">Tunivisions Pre-Event</span></a>
</div></header>
<main class="section"><div class="container auth-wrap">
  <div class="auth-head"><img src="/assets/images/logo.png" alt=""><h1 class="auth-title">Mot de passe oublié</h1></div>
  <?php if($err): ?><div class="auth-alert">⚠️ <?php echo $err; ?></div><?php endif; ?>
  <?php if($msg): ?><div class="card">✅ <?php echo $msg; ?></div>
  <p class="auth-note"><a href="/club/login.php" class="btn" style="margin-top:10px;display:inline-block">← Retour à la connexion</a></p>
  <?php else: ?>
  <form method="post" class="card auth-card">
    <?php csrf_field(); ?>
    <div class="row"><label>Nom d’utilisateur ou email<input class="input" type="text" name="identifier" required></label></div>
    <div class="auth-actions"><button class="btn" type="submit">Envoyer le lien</button></div>
    <p class="auth-note">Vous recevrez un lien valable 1 heure.</p>
  </form>
  <?php endif; ?>
</div></main>
<script src="/assets/js/app.js"></script>
</body></html>
