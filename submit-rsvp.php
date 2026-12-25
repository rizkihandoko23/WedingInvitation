<?php
session_start();
require __DIR__.'/config/database.php';
require __DIR__.'/config/functions.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php#rsvp'); exit; }
$name=trim($_POST['name']??''); $attendance=$_POST['attendance']??''; $pax=(int)($_POST['pax']??1); $message=trim($_POST['message']??''); $token=trim($_POST['token']??'');
if ($name==='' || !in_array($attendance,['Hadir','Tidak hadir'],true) || $pax<1 || $pax>4) exit('Data tidak valid. Silakan kembali dan periksa formulir.');
$guestId=null;
if($token!==''){ $s=$db->prepare('SELECT id FROM guests WHERE token=? LIMIT 1');$s->bind_param('s',$token);$s->execute();$r=$s->get_result()->fetch_assoc();$guestId=$r['id']??null; }
$s=$db->prepare('INSERT INTO rsvps(guest_id,guest_name,attendance,pax,message) VALUES(?,?,?,?,?)');$s->bind_param('issis',$guestId,$name,$attendance,$pax,$message);$s->execute();
?><!doctype html><html lang="id"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Terima kasih</title><link rel="stylesheet" href="assets/css/style.css"><body class="thankyou"><main><span class="kicker">TERIMA KASIH</span><h1>Pesan Anda<br>telah kami terima.</h1><p>Terima kasih atas waktu, doa, dan perhatian yang diberikan.</p><a class="primary-button" href="index.php">Kembali ke undangan</a></main></body></html>
