<?php
function h($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function clean($v){ return trim((string)$v); }
function json_read($path){ if(!file_exists($path)) return []; $s=file_get_contents($path); $d=json_decode($s,true); return is_array($d)?$d:[]; }
function json_write($path,$data){ $dir=dirname($path); if(!is_dir($dir)) mkdir($dir,0700,true); file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE)); }
function id_new(){ return date('Ymd_His') . '_' . bin2hex(random_bytes(3)); }
function log_security($msg){
  $dir = __DIR__ . '/../storage/logs'; if(!is_dir($dir)) mkdir($dir,0700,true);
  $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
  $ua = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
  $line = sprintf("[%s] %s | ip=%s | ua=%s\n", date('c'), $msg, $ip, $ua);
  file_put_contents($dir.'/security.log', $line, FILE_APPEND);
}
