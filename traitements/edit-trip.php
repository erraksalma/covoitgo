<?php
require __DIR__.'/../config/database.php';
require_once __DIR__.'/../includes/functions.php';
login_required();require_post();
$id=filter_var($_POST['id']??null,FILTER_VALIDATE_INT);
$departure=trim($_POST['departure_city']??'');
$arrival=trim($_POST['arrival_city']??'');
$date=trim($_POST['trip_date']??'');
$time=trim($_POST['trip_hour']??'');
$price=filter_var($_POST['price']??null,FILTER_VALIDATE_FLOAT);
$seats=filter_var($_POST['available_seats']??null,FILTER_VALIDATE_INT);
$dateParts=explode('-',$date);
$validDate=count($dateParts)===3&&checkdate((int)$dateParts[1],(int)$dateParts[2],(int)$dateParts[0]);
if($id===false||$id<1||$departure===''||$arrival===''||$departure===$arrival||strlen($departure)>50||strlen($arrival)>50||!$validDate||$date<date('Y-m-d')||!preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/',$time)||$price===false||$price<=0||$seats===false||$seats<1){
    notice('Informations invalides. Vérifiez les champs du trajet.');go('/pages/my-trips.php');
}
$statement=$conn->prepare('UPDATE trips SET departure_city=?,arrival_city=?,trip_date=?,trip_hour=?,price=?,available_seats=? WHERE id=? AND driver_id=?');
$statement->bind_param('ssssdiii',$departure,$arrival,$date,$time,$price,$seats,$id,$_SESSION['user_id']);
$statement->execute();
if($statement->affected_rows===0){
    $check=$conn->prepare('SELECT id FROM trips WHERE id=? AND driver_id=?');
    $check->bind_param('ii',$id,$_SESSION['user_id']);$check->execute();
    if(!$check->get_result()->fetch_assoc()){notice('Trajet introuvable ou accès refusé.');go('/pages/my-trips.php');}
}
notice('Trajet modifié.');go('/pages/my-trips.php');
