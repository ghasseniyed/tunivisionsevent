<?php
require_once __DIR__.'/db.php';
require_once __DIR__.'/security.php';
if (session_status()===PHP_SESSION_NONE) session_start();
function club_login($username,$password){
  if (sec_is_locked('club',$username)) return 'locked';
  $c = club_find_by_username($username);
  if (!$c || !password_verify($password, $c['password_hash'] ?? '')){ sec_register_fail('club',$username); return false; }
  sec_reset('club',$username); session_regenerate_id(true); $_SESSION['club_id'] = $c['id']; log_security("club_login_success user=$username"); return true;
}
function club_current(){ if (empty($_SESSION['club_id'])) return null; return club_find_by_id($_SESSION['club_id']); }
function club_require(){ $c = club_current(); if (!$c){ header('Location: /club/login.php?e=1'); exit; } return $c; }
function club_logout(){ unset($_SESSION['club_id']); session_regenerate_id(true); }
