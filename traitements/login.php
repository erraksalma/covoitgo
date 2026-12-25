<?php
require __DIR__.'/../config/database.php';
require_once __DIR__.'/../includes/functions.php';
require_post();
$email=trim($_POST['email']??'');
$password=$_POST['password']??'';
if(!filter_var($email,FILTER_VALIDATE_EMAIL)||$password===''){notice('Vérifiez votre adresse e-mail et votre mot de passe.');go('/pages/login.php');}
$statement=$conn->prepare('SELECT id,full_name,password FROM users WHERE email=?');
$statement->bind_param('s',$email);
$statement->execute();
$user=$statement->get_result()->fetch_assoc();
if(!$user||!password_verify($password,$user['password'])){notice('Identifiants incorrects.');go('/pages/login.php');}
session_regenerate_id(true);
$_SESSION['user_id']=(int)$user['id'];
$_SESSION['full_name']=$user['full_name'];
go('/');
