<?php
if (session_status()===PHP_SESSION_NONE) session_start();
if (!function_exists('csrf_token')) {
  function csrf_token(){ if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token']=bin2hex(random_bytes(32)); return $_SESSION['csrf_token']; }
  function csrf_field(){ echo '<input type="hidden" name="csrf_token" value="'.htmlspecialchars(csrf_token(), ENT_QUOTES).'">'; }
  function csrf_validate($t){
    $ok = isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $t ?? '');
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); // rotate
    return $ok;
  }
}
