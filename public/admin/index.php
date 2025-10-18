<?php require_once __DIR__.'/../../src/boot.php'; require_once __DIR__.'/../../src/auth_admin.php'; require_once __DIR__.'/../../src/db.php'; require_once __DIR__.'/../../src/mailer.php'; admin_require();
$action = $_GET['action'] ?? ''; $id = $_GET['id'] ?? ''; $msg = '';
if ($action==='approve' && $id){
  $file = __DIR__ . '/../../storage/submissions/' . basename($id) . '.json';
  if (file_exists($file)){
    $data = json_decode(file_get_contents($file), true);
    status_set($id,'approved'); $club = club_find_by_id($data['club_id']);
    $to = $club['email'] ?? (getenv('SMTP_TO') ?: 'iyed.gharsalli@esprit.tn');
    $subject = "Validation Pré-event — ".h($data['event_name'] ?? $id);
    $html = "<div style='font-family:Poppins,Arial;line-height:1.5'><h2 style='color:#E2003B;margin:0 0 8px'>Tunivisions Pre-Event — Validation</h2><p>Bonjour <strong>".h($club['name'] ?? 'Club')."</strong>,</p><p>Bonne nouvelle 🎉 votre pré-event a été <strong>VALIDÉ</strong>.</p><ul><li><strong>Événement :</strong> ".h($data['event_name'])."</li><li><strong>Date :</strong> ".h($data['event_date'])."</li><li><strong>Ville :</strong> ".h($data['city'])."</li><li><strong>Lieu :</strong> ".h($data['venue'])."</li></ul><p>Merci pour votre engagement.<br>Dream Big, Work Hard, Think Tunivisions.</p></div>";
    if (send_mail($to, $subject, $html, null)) $msg = "Pré-event validé et email envoyé au club."; else $msg = "Pré-event validé (email non envoyé — vérifier SMTP).";
  }
} elseif ($action==='reject' && $id){ status_set($id,'rejected'); $msg = "Pré-event rejeté."; }
$subs = submissions_list();
?>
<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Admin — Pré-events</title><link rel="stylesheet" href="/assets/css/style.css"></head>
<body><header class="site-header"><div class="container"><a class="brand" href="/foundation.php"><img src="/assets/images/logo.png" alt=""><span class="brand-name">Tunivisions Pre-Event</span></a><nav class="nav"><a href="/admin/index.php">Pré-events</a><a href="/admin/clubs.php">Clubs</a><a href="/admin/logout.php">Déconnexion</a><button class="theme-toggle" data-toggle-theme>🌙/☀️</button></nav></div></header>
<main class="section"><div class="container"><h1>Pré-events (Admin)</h1><?php if($msg): ?><div class="card">✅ <?php echo h($msg); ?></div><?php endif; ?>
<table class="table"><thead><tr><th>Date</th><th>Club</th><th>Événement</th><th>Ville</th><th>Lieu</th><th>Participants</th><th>Budget</th><th>Statut</th><th>Actions</th></tr></thead><tbody>
<?php foreach($subs as $s): $st=status_get($s['id']); ?>
<tr class="reveal"><td><?php echo h($s['created_at']); ?></td><td><?php echo h($s['club_name']); ?></td><td><?php echo h($s['event_name']); ?></td><td><?php echo h($s['city']); ?></td><td><?php echo h($s['venue']); ?></td><td><?php echo h($s['expected_attendees']); ?></td><td><?php echo h($s['budget_estimate']); ?></td><td><span class="badge"><?php echo h($st); ?></span></td><td><?php if($st!=='approved'): ?><a class="btn" href="/admin/index.php?action=approve&id=<?php echo urlencode($s['id']); ?>">Valider</a><?php endif; ?> <?php if($st!=='rejected'): ?><a class="btn" href="/admin/index.php?action=reject&id=<?php echo urlencode($s['id']); ?>" style="background:#555">Rejeter</a><?php endif; ?></td></tr>
<?php endforeach; ?></tbody></table></div></main>
<script src="/assets/js/app.js"></script></body></html>
