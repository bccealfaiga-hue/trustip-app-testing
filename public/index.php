<?php

require_once '../app/init.php'; //boothstraping, jadi memanggil satu file dan satu file itu akan memanggil seluruh aplikasi mvc nya

if( !session_id() ) session_start(); // <--- TAMBAHKAN INI (WAJIB!)

require_once '../app/init.php';

$app = new App;

?>

