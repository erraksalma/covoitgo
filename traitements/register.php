<?php
require __DIR__.'/../config/database.php';
require_once __DIR__.'/../includes/functions.php';
require_post();
$name=trim($_POST['full_name']??'');
$email=trim($_POST['email']??'');
$phone=trim($_POST['phone_number']??'');
$password=$_POST['password']??'';
if($name===''||strlen($name)>50||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>100||$phone===''||strlen($phone)>20||strlen($password)<8){
    notice('Vérifiez les champs du formulaire.');go('/pages/register.php');
}
$hash=password_hash($password,PASSWORD_DEFAULT);
try{
    $statement=$conn->prepare('INSERT INTO users(full_name,email,phone_number,password) VALUES(?,?,?,?)');
    $statement->bind_param('ssss',$name,$email,$phone,$hash);
    $statement->execute();
    notice('Compte créé. Connectez-vous.');go('/pages/login.php');
}catch(mysqli_sql_exception $error){
    if($error->getCode()===1062)notice('Cette adresse e-mail est déjà utilisée.');
    else notice('Inscription impossible pour le moment.');
    go('/pages/register.php');
}
