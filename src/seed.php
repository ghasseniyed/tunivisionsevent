<?php require_once __DIR__.'/util.php';
$clubsPath = __DIR__ . '/../storage/db/clubs.json';
if (!file_exists($clubsPath) || trim((string)file_get_contents($clubsPath))===''){ file_put_contents($clubsPath, json_encode([], JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE)); }
$clubs = json_read($clubsPath);
if (is_array($clubs) && count($clubs)===0){
  $clubs[] = ['id' => date('Ymd_His') . '_' . bin2hex(random_bytes(3)), 'name' => 'Club ESPRIT', 'email' => 'club.esprit@esprit.tn', 'username' => 'esprit', 'password_hash' => password_hash('test123', PASSWORD_BCRYPT)];
  json_write($clubsPath, $clubs);
}
