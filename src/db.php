<?php
require_once __DIR__.'/util.php';
const CLUBS_FILE = __DIR__ . '/../storage/db/clubs.json';
const STATUS_FILE = __DIR__ . '/../storage/db/status.json';
const SUB_DIR = __DIR__ . '/../storage/submissions';
const SUB_CSV = __DIR__ . '/../storage/submissions.csv';
function clubs_all(){ return json_read(CLUBS_FILE); }
function clubs_save($clubs){ json_write(CLUBS_FILE,$clubs); }
function club_find_by_username($username){
  foreach (clubs_all() as $c) if (isset($c['username']) && strtolower($c['username'])===strtolower($username)) return $c;
  return null;
}
function club_find_by_id($id){
  foreach (clubs_all() as $c) if (isset($c['id']) && $c['id']===$id) return $c;
  return null;
}
function status_all(){ return json_read(STATUS_FILE); }
function status_set($sub_id,$status){ $st = status_all(); $st[$sub_id]=$status; json_write(STATUS_FILE,$st); }
function status_get($sub_id){ $st=status_all(); return $st[$sub_id] ?? 'pending'; }
function submissions_csv_init(){
  if (!file_exists(SUB_CSV)) file_put_contents(SUB_CSV,"id,club_id,club_name,event,date,city,venue,attendees,budget,contact_person,contact_email,description,created_at\n");
}
function submission_save($payload){
  if (!is_dir(SUB_DIR)) mkdir(SUB_DIR,0700,true);
  $id = $payload['id'];
  file_put_contents(SUB_DIR."/$id.json", json_encode($payload, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
  submissions_csv_init();
  $line = [
    $payload['id'],$payload['club_id'],$payload['club_name'],$payload['event_name'],$payload['event_date'],$payload['city'],$payload['venue'],$payload['expected_attendees'],$payload['budget_estimate'],$payload['contact_person'],$payload['contact_email'],preg_replace('/[\r\n]+/',' ', $payload['description'] ?? ''),$payload['created_at']
  ];
  $fp=fopen(SUB_CSV,'a'); fputcsv($fp,$line); fclose($fp);
  status_set($id,'pending');
}
function submissions_list(){
  $items=[]; if (!is_dir(SUB_DIR)) return $items;
  foreach (glob(SUB_DIR.'/*.json') as $f){ $s = json_decode(file_get_contents($f), true); if (is_array($s)) $items[]=$s; }
  usort($items, function($a,$b){ return strcmp($b['created_at'],$a['created_at']); }); return $items;
}
