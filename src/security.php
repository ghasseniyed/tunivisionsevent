<?php
require_once __DIR__.'/util.php';
const ATTEMPTS_FILE = __DIR__ . '/../storage/security/attempts.json';
const MAX_ATTEMPTS = 3;
const LOCK_SECONDS = 300; // 5 minutes
function sec_attempts_all(){ return json_read(ATTEMPTS_FILE); }
function sec_attempts_save($arr){ json_write(ATTEMPTS_FILE,$arr); }
function sec_key($area, $username){ $ip = $_SERVER['REMOTE_ADDR'] ?? 'ip'; return strtolower($area).':'.strtolower($username).':'.$ip; }
function sec_is_locked($area,$username){
  $key = sec_key($area,$username); $all = sec_attempts_all();
  if (!isset($all[$key])) return false;
  $info = $all[$key];
  if (($info['count'] ?? 0) < MAX_ATTEMPTS) return false;
  $elapsed = time() - ($info['last'] ?? 0);
  if ($elapsed > LOCK_SECONDS) { unset($all[$key]); sec_attempts_save($all); return false; }
  return true;
}
function sec_register_fail($area,$username){
  $key = sec_key($area,$username); $all = sec_attempts_all();
  $info = $all[$key] ?? ['count'=>0,'last'=>0];
  $info['count'] = ($info['count'] ?? 0) + 1; $info['last'] = time();
  $all[$key] = $info; sec_attempts_save($all);
  log_security("login_fail area=$area user=$username count={$info['count']}");
}
function sec_reset($area,$username){
  $key = sec_key($area,$username); $all = sec_attempts_all();
  if (isset($all[$key])) { unset($all[$key]); sec_attempts_save($all); }
}
