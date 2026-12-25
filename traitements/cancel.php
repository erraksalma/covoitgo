<?php
require __DIR__.'/../config/database.php';
require_once __DIR__.'/../includes/functions.php';
login_required();require_post();
$reservationId=filter_var($_POST['id']??null,FILTER_VALIDATE_INT);
if($reservationId===false||$reservationId<1){notice('Réservation introuvable.');go('/pages/my-reservations.php');}
try{
    $conn->begin_transaction();
    $statement=$conn->prepare("SELECT trip_id,seats_reserved FROM reservations WHERE id=? AND passenger_id=? AND status='pending' FOR UPDATE");
    $statement->bind_param('ii',$reservationId,$_SESSION['user_id']);$statement->execute();
    $reservation=$statement->get_result()->fetch_assoc();
    if(!$reservation)throw new RuntimeException('Réservation introuvable ou déjà annulée.');
    $statement=$conn->prepare("UPDATE reservations SET status='cancelled' WHERE id=? AND passenger_id=? AND status='pending'");
    $statement->bind_param('ii',$reservationId,$_SESSION['user_id']);$statement->execute();
    $statement=$conn->prepare('UPDATE trips SET available_seats=available_seats+? WHERE id=?');
    $statement->bind_param('ii',$reservation['seats_reserved'],$reservation['trip_id']);$statement->execute();
    $conn->commit();notice('Réservation annulée.');
}catch(RuntimeException $error){
    $conn->rollback();
    notice($error->getMessage());
}catch(Throwable $error){
    $conn->rollback();notice('Annulation impossible pour le moment.');
}
go('/pages/my-reservations.php');
