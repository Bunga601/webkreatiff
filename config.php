<?php
if(session_status()===PHP_SESSION_NONE) session_start();
try{
 $pdo=new PDO("mysql:host=localhost;dbname=webkreatif;charset=utf8mb4","root","",[
  PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC
 ]);
}catch(PDOException $e){die("Database belum siap. Import database.sql melalui phpMyAdmin. ".htmlspecialchars($e->getMessage()));}
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function rupiah($v){return 'Rp'.number_format($v,0,',','.');}
