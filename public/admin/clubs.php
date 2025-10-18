<?php require_once __DIR__.'/../../src/boot.php'; require_once __DIR__.'/../../src/auth_admin.php'; require_once __DIR__.'/../../src/db.php'; admin_require();
$clubs = clubs_all(); $action = $_GET['action'] ?? ''; $id = $_GET['id'] ?? ''; $msg = '';
if ($_SERVER['REQUEST_METHOD']==='POST'){
  if (!csrf_validate($_POST['csrf_token'] ?? '')) { $msg='CSRF invalide'; }
  else {
    $clubs = clubs_all();
    if (($_POST['op'] ?? '')==='create'){
      $new = ['id'=>id_new(),'name'=>clean($_POST['name'] ?? ''),'email'=>clean($_POST['email'] ?? ''),'username'=>clean($_POST['username'] ?? ''),'password_hash'=>password_hash($_POST['password'] ?? '', PASSWORD_BCRYPT)];
      $clubs[]=$new; clubs_save($clubs); $msg='Club ajouté';
    } elseif (($_POST['op'] ?? '')==='update'){
      foreach ($clubs as &$c){ if ($c['id']===$_POST['id']){ $c['name']=clean($_POST['name'] ?? $c['name']); $c['email']=clean($_POST['email'] ?? $c['email']); $c['username']=clean($_POST['username'] ?? $c['username']); if (!empty($_POST['password'])) $c['password_hash']=password_hash($_POST['password'], PASSWORD_BCRYPT); } } unset($c); clubs_save($clubs); $msg='Club modifié';
    }
  }
} elseif ($action==='delete' && $id){ $clubs = array_values(array_filter($clubs, fn($c)=>$c['id']!==$id)); clubs_save($clubs); $msg='Club supprimé'; }
$clubs = clubs_all();
?>
<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Admin — Clubs</title><link rel="stylesheet" href="/assets/css/style.css"></head>
<body><header class="site-header"><div class="container"><a class="brand" href="/foundation.php"><img src="/assets/images/logo.png" alt=""><span class="brand-name">Tunivisions Pre-Event</span></a><nav class="nav"><a href="/admin/index.php">Pré-events</a><a href="/admin/clubs.php">Clubs</a><a href="/admin/logout.php">Déconnexion</a><button class="theme-toggle" data-toggle-theme>🌙/☀️</button></nav></div></header>
<main class="section"><div class="container"><h1>Gestion des clubs</h1><?php if($msg): ?><div class="card">✅ <?php echo h($msg); ?></div><?php endif; ?>
<div class="grid-2">
  <div class="card reveal"><h3>Ajouter un club</h3><form method="post"><?php csrf_field(); ?><input type="hidden" name="op" value="create">
    <div class="row"><label>Nom du club<input class="input" name="name" required></label></div>
    <div class="row"><label>Email du club<input class="input" type="email" name="email" required></label></div>
    <div class="row grid-2"><label>Username<input class="input" name="username" required></label><label>Mot de passe<input class="input" type="password" name="password" required></label></div>
    <button class="btn">Ajouter</button></form></div>
  <div class="card reveal"><h3>Modifier un club</h3><form method="post"><?php csrf_field(); ?><input type="hidden" name="op" value="update">
    <div class="row"><label>Choisir<select class="input" name="id" required><option value="">—</option><?php foreach($clubs as $c): ?><option value="<?php echo h($c['id']); ?>"><?php echo h($c['name'].' ('.$c['username'].')'); ?></option><?php endforeach; ?></select></label></div>
    <div class="row"><label>Nouveau nom<input class="input" name="name"></label></div>
    <div class="row"><label>Nouveau mail<input class="input" type="email" name="email"></label></div>
    <div class="row"><label>Nouveau username<input class="input" name="username"></label></div>
    <div class="row"><label>Nouveau mot de passe (laisser vide pour ne pas changer)<input class="input" type="password" name="password"></label></div>
    <button class="btn">Modifier</button></form></div></div>
<div class="card" style="margin-top:16px"><h3>Liste des clubs</h3><table class="table"><thead><tr><th>Nom</th><th>Email</th><th>Username</th><th>Actions</th></tr></thead><tbody>
<?php foreach($clubs as $c): ?><tr class="reveal"><td><?php echo h($c['name']); ?></td><td><?php echo h($c['email']); ?></td><td><?php echo h($c['username']); ?></td><td><a class="btn" href="/admin/clubs.php?action=delete&id=<?php echo urlencode($c['id']); ?>" onclick="return confirm('Supprimer ce club ?')">Supprimer</a></td></tr><?php endforeach; ?>
</tbody></table></div></div></main><script src="/assets/js/app.js"></script></body></html>
