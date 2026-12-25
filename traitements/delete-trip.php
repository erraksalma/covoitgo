<?php
require __DIR__.'/../config/database.php';
require_once __DIR__.'/../includes/functions.php';
login_required();require_post();
$id=filter_var($_POST['id']??null,FILTER_VALIDATE_INT);
if($id===false||$id<1){notice('Trajet introuvable.');go('/pages/my-trips.php');}
try{
    $conn->begin_transaction();
    $statement=$conn->prepare('SELECT id FROM trips WHERE id=? AND driver_id=? FOR UPDATE');
    $statement->bind_param('ii',$id,$_SESSION['user_id']);$statement->execute();
    if(!$statement->get_result()->fetch_assoc())throw new RuntimeException('Trajet introuvable ou accès refusé.');
    $statement=$conn->prepare('SELECT id FROM reservations WHERE trip_id=? LIMIT 1');
    $statement->bind_param('i',$id);$statement->execute();
    if($statement->get_result()->fetch_assoc())throw new RuntimeException('Ce trajet a des réservations. Annulez-les avant de supprimer le trajet.');
    $statement=$conn->prepare('DELETE FROM trips WHERE id=? AND driver_id=?');
    $statement->bind_param('ii',$id,$_SESSION['user_id']);$statement->execute();
    $conn->commit();notice('Trajet supprimé.');
}catch(RuntimeException $error){
    $conn->rollback();notice($error->getMessage());
}catch(Throwable $error){
    $conn->rollback();notice('Suppression impossible pour le moment.');
}
go('/pages/my-trips.php');
