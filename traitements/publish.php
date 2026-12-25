<?php
require __DIR__.'/../config/database.php';
require_once __DIR__.'/../includes/functions.php';
login_required();require_post();
$departure=trim($_POST['departure_city']??'');
$arrival=trim($_POST['arrival_city']??'');
$date=trim($_POST['trip_date']??'');
$time=trim($_POST['trip_hour']??'');
$price=filter_var($_POST['price']??null,FILTER_VALIDATE_FLOAT);
$seats=filter_var($_POST['available_seats']??null,FILTER_VALIDATE_INT);
$dateParts=explode('-',$date);
$validDate=count($dateParts)===3&&checkdate((int)$dateParts[1],(int)$dateParts[2],(int)$dateParts[0]);
if($departure===''||$arrival===''||$departure===$arrival||strlen($departure)>50||strlen($arrival)>50||!$validDate||$date<date('Y-m-d')||!preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/',$time)||$price===false||$price<=0||$seats===false||$seats<1){
    notice('Informations invalides. Vérifiez les villes, la date, l’heure, le prix et les places.');go('/pages/publish.php');
}
$statement=$conn->prepare('INSERT INTO trips(driver_id,departure_city,arrival_city,trip_date,trip_hour,price,available_seats) VALUES(?,?,?,?,?,?,?)');
$statement->bind_param('issssdi',$_SESSION['user_id'],$departure,$arrival,$date,$time,$price,$seats);
$statement->execute();
notice('Trajet publié.');go('/pages/my-trips.php');
