<?php
require_once __DIR__.'/util.php';

const TOKENS_FILE = __DIR__ . '/../storage/security/tokens.json';
const TOKEN_TTL = 3600; // 1 hour

function tokens_all(){ return json_read(TOKENS_FILE); }
function tokens_save($arr){ json_write(TOKENS_FILE,$arr); }

function token_create($club_id){
  $all = tokens_all();
  $token = bin2hex(random_bytes(32));
  $all[$token] = ['club_id'=>$club_id, 'created_at'=>time()];
  tokens_save($all);
  return $token;
}

function token_find($token){
  $all = tokens_all();
  if (!isset($all[$token])) return null;
  $rec = $all[$token];
  if ((time() - ($rec['created_at'] ?? 0)) > TOKEN_TTL){
    unset($all[$token]); tokens_save($all);
    return null;
  }
  return $rec;
}

function token_invalidate($token){
  $all = tokens_all();
  if (isset($all[$token])){ unset($all[$token]); tokens_save($all); }
}
