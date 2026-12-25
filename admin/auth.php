<?php
session_start();
require __DIR__.'/../config/database.php';
require __DIR__.'/../config/functions.php';
if(empty($_SESSION['admin_id'])){header('Location: login.php');exit;}
