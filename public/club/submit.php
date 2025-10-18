<?php require_once __DIR__.'/../../src/boot.php'; require_once __DIR__.'/../../src/auth_club.php'; require_once __DIR__.'/../../src/db.php';
$c = club_require(); if ($_SERVER['REQUEST_METHOD']!=='POST'){ http_response_code(405); echo "Méthode non autorisée"; exit; }
if (!csrf_validate($_POST['csrf_token'] ?? '')){ http_response_code(400); echo "CSRF invalide"; exit; }
$event_name = clean($_POST['event_name'] ?? ''); $event_date = clean($_POST['event_date'] ?? '');
$city = clean($_POST['city'] ?? ''); $venue = clean($_POST['venue'] ?? '');
$attendees = (int)($_POST['expected_attendees'] ?? 0); $budget = (float)($_POST['budget_estimate'] ?? 0);
$contact_person = clean($_POST['contact_person'] ?? ''); $contact_email = clean($_POST['contact_email'] ?? ''); $description = clean($_POST['description'] ?? '');
$errors=[]; if ($event_name==='' || strlen($event_name)>120) $errors[]="Nom d’événement invalide";
if ($event_date==='') $errors[]="Date requise"; if ($city==='' || strlen($city)>60) $errors[]="Ville invalide";
if ($venue==='' || strlen($venue)>120) $errors[]="Lieu invalide";
if (!filter_var($contact_email, FILTER_VALIDATE_EMAIL)) $errors[]="Email de contact invalide";
if ($contact_person==='' || strlen($contact_person)>80) $errors[]="Responsable invalide";
if ($attendees<0 || $attendees>20000) $errors[]="Participants attendus invalide";
if ($budget<0 || $budget>1000000) $errors[]="Budget invalide";
if ($errors){ echo "<!doctype html><meta charset='utf-8'><link rel='stylesheet' href='/assets/css/style.css'><main class='section'><div class='container'><div class='card'><h2>Corriger :</h2><ul>"; foreach($errors as $e) echo "<li>".h($e)."</li>"; echo "</ul><p><a class='btn' href='/club/index.php'>← Retour</a></p></div></div></main>"; exit; }
$id = id_new(); $payload = ['id'=>$id,'club_id'=>$c['id'],'club_name'=>$c['name'],'event_name'=>$event_name,'event_date'=>$event_date,'city'=>$city,'venue'=>$venue,'expected_attendees'=>$attendees,'budget_estimate'=>$budget,'contact_person'=>$contact_person,'contact_email'=>$contact_email,'description'=>$description,'created_at'=>date('c')];
submission_save($payload);
echo "<!doctype html><meta charset='utf-8'><link rel='stylesheet' href='/assets/css/style.css'><main class='section'><div class='container'><div class='card'><h1>Merci !</h1><p>Votre pré-event a été soumis. Statut: <span class='badge'>en attente</span>.</p><p><a class='btn' href='/club/index.php'>← Retour à l’espace club</a></p></div></div></main>";
