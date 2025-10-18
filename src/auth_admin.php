<?php
require_once __DIR__.'/security.php';
if (session_status()===PHP_SESSION_NONE) session_start();
const ADMIN_USER = 'admin';
const ADMIN_HASH = '$2y$10$OQCnvsFSD9MDiBZ62R4egOGT0sfrn1Z8BdDWh1amC/bRPX7w2WyCq'; // admin321 // admin123
function admin_login($u,$p){
  if (sec_is_locked('admin',$u)) return 'locked';
  if ($u!==ADMIN_USER || !password_verify($p, ADMIN_HASH)) { sec_register_fail('admin',$u); return false; }
  sec_reset('admin',$u); session_regenerate_id(true); $_SESSION['admin']=true; log_security("admin_login_success user=$u"); return true;
}
function admin_require(){ if (empty($_SESSION['admin'])){ header('Location: /admin/login.php?e=1'); exit; } return true; }
function admin_logout(){ unset($_SESSION['admin']); session_regenerate_id(true); }
