<?php
session_start(); require __DIR__.'/../config/database.php'; require __DIR__.'/../config/functions.php';
$count=(int)$db->query('SELECT COUNT(*) c FROM admins')->fetch_assoc()['c'];
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if($count===0 && isset($_POST['create_admin'])){
  $u=trim($_POST['username']??'');$p=$_POST['password']??'';
  if(strlen($u)<3||strlen($p)<8)$error='Username minimal 3 karakter dan password minimal 8 karakter.';
  else{$hash=password_hash($p,PASSWORD_DEFAULT);$s=$db->prepare('INSERT INTO admins(username,password_hash) VALUES(?,?)');$s->bind_param('ss',$u,$hash);$s->execute();$_SESSION['admin_id']=$db->insert_id;$_SESSION['admin_username']=$u;header('Location: index.php');exit;}
 }else{
  $u=trim($_POST['username']??'');$p=$_POST['password']??'';$s=$db->prepare('SELECT id,username,password_hash FROM admins WHERE username=? LIMIT 1');$s->bind_param('s',$u);$s->execute();$a=$s->get_result()->fetch_assoc();
  if($a&&password_verify($p,$a['password_hash'])){session_regenerate_id(true);$_SESSION['admin_id']=$a['id'];$_SESSION['admin_username']=$a['username'];header('Location: index.php');exit;} $error='Username atau password tidak sesuai.';
 }
}
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin · Wedding Studio</title><link rel="stylesheet" href="../assets/css/admin.css"></head><body class="login-page"><main class="login-card"><span class="admin-kicker">WEDDING STUDIO / ADMIN</span><h1><?=$count===0?'Buat akun admin':'Selamat datang kembali.'?></h1><p><?=$count===0?'Buat akun administrator pertama untuk mengelola undangan.':'Masuk untuk mengelola detail dan daftar tamu undangan.'?></p><?php if($error):?><div class="alert"><?=h($error)?></div><?php endif;?><form method="post"><?php if($count===0):?><input type="hidden" name="create_admin" value="1"><?php endif;?><label>Username<input name="username" autocomplete="username" required></label><label>Password<input type="password" name="password" autocomplete="<?=$count===0?'new-password':'current-password'?>" required minlength="<?=$count===0?'8':'1'?>"></label><button class="admin-button" type="submit"><?=$count===0?'Buat akun admin':'Masuk ke dashboard'?></button></form><a href="../index.php">Lihat halaman undangan</a></main></body></html>
