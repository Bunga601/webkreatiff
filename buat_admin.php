<?php
require 'config.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $username=trim($_POST['username']);$password=$_POST['password'];
 if(strlen($password)<8) die('Password minimal 8 karakter.');
 $s=$pdo->prepare("INSERT INTO admins(username,password) VALUES(?,?)");
 $s->execute([$username,password_hash($password,PASSWORD_DEFAULT)]);
 echo 'Admin berhasil dibuat. Demi keamanan, hapus file buat_admin.php sekarang.';
 exit;
}
?><!doctype html><html lang="id"><meta charset="utf-8"><title>Buat Admin</title><form method="post"><h2>Buat akun admin WebKreatif</h2><p>Jalankan sekali, lalu hapus file ini.</p><label>Username <input name="username" required></label><br><label>Password minimal 8 karakter <input type="password" name="password" required></label><br><button>Buat admin</button></form></html>