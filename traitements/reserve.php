<?php
require __DIR__.'/../config/database.php';
require_once __DIR__.'/../includes/functions.php';
login_required();require_post();
$tripId=filter_var($_POST['trip_id']??null,FILTER_VALIDATE_INT);
$seats=filter_var($_POST['seats']??null,FILTER_VALIDATE_INT);
if($tripId===false||$tripId<1||$seats===false||$seats<1){notice('Nombre de places invalide.');go('/pages/trips.php');}
try{
    $conn->begin_transaction();
    $statement=$conn->prepare('SELECT driver_id,available_seats FROM trips WHERE id=? FOR UPDATE');
    $statement->bind_param('i',$tripId);$statement->execute();
    $trip=$statement->get_result()->fetch_assoc();
    if(!$trip)throw new RuntimeException('Trajet introuvable.');
    if((int)$trip['driver_id']===(int)$_SESSION['user_id'])throw new RuntimeException('Vous ne pouvez pas réserver votre propre trajet.');
    if($seats>(int)$trip['available_seats'])throw new RuntimeException('Il ne reste pas assez de places.');
    $statement=$conn->prepare("SELECT id FROM reservations WHERE trip_id=? AND passenger_id=? AND status<>'cancelled' LIMIT 1");
    $statement->bind_param('ii',$tripId,$_SESSION['user_id']);$statement->execute();
    if($statement->get_result()->fetch_assoc())throw new RuntimeException('Vous avez déjà une réservation pour ce trajet.');
    $statement=$conn->prepare("INSERT INTO reservations(trip_id,passenger_id,seats_reserved,status) VALUES(?,?,?,'pending')");
    $statement->bind_param('iii',$tripId,$_SESSION['user_id'],$seats);$statement->execute();
    $statement=$conn->prepare('UPDATE trips SET available_seats=available_seats-? WHERE id=?');
    $statement->bind_param('ii',$seats,$tripId);$statement->execute();
    $conn->commit();
    notice('Réservation enregistrée.');
}catch(RuntimeException $error){
    $conn->rollback();notice($error->getMessage());
}catch(Throwable $error){
    $conn->rollback();notice('La réservation est impossible pour le moment.');
}
go('/pages/my-reservations.php');
