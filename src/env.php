<?php
if (!function_exists('load_env')) {
  function load_env($path){
    if (!file_exists($path)) return;
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
      $trim = trim($line);
      if ($trim === '' || str_starts_with($trim, '#')) continue;
      [$k,$v] = array_pad(explode('=', $line, 2), 2, '');
      $k = trim($k); $v = trim($v);
      if ($k !== '') putenv("$k=$v");
    }
  }
}
