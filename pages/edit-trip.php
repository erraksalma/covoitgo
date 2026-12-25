<?php
require __DIR__.'/../config/database.php';
require_once __DIR__.'/../includes/functions.php';
login_required();
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT)?:0;
$statement=$conn->prepare('SELECT * FROM trips WHERE id=? AND driver_id=?');
$statement->bind_param('ii',$id,$_SESSION['user_id']);
$statement->execute();
$trip=$statement->get_result()->fetch_assoc();
$title=$trip?'Modifier un trajet':'Trajet introuvable';
require __DIR__.'/../includes/header.php';
if(!$trip){http_response_code(404);?><p>Trajet introuvable ou accès refusé.</p><?php require __DIR__.'/../includes/footer.php';exit;}
?>
<form class="max-w-xl mx-auto bg-white border rounded-2xl p-7 space-y-4" method="post" action="<?=e(app_url('/traitements/edit-trip.php'))?>">
    <?=csrf_field()?>
    <h1 class="text-3xl font-bold">Modifier mon trajet</h1>
    <input type="hidden" name="id" value="<?=$id?>">
    <label class="block">Départ<input class="mt-1 w-full border rounded-lg" name="departure_city" value="<?=e($trip['departure_city'])?>" maxlength="50" required></label>
    <label class="block">Arrivée<input class="mt-1 w-full border rounded-lg" name="arrival_city" value="<?=e($trip['arrival_city'])?>" maxlength="50" required></label>
    <label class="block">Date<input class="mt-1 w-full border rounded-lg" type="date" name="trip_date" min="<?=date('Y-m-d')?>" value="<?=e($trip['trip_date'])?>" required></label>
    <label class="block">Heure<input class="mt-1 w-full border rounded-lg" type="time" name="trip_hour" value="<?=e(substr($trip['trip_hour'],0,5))?>" required></label>
    <label class="block">Prix<input class="mt-1 w-full border rounded-lg" type="number" min="0.01" step="0.01" name="price" value="<?=e($trip['price'])?>" required></label>
    <label class="block">Places disponibles<input class="mt-1 w-full border rounded-lg" type="number" min="1" name="available_seats" value="<?=(int)$trip['available_seats']?>" required></label>
    <button class="w-full bg-emerald-700 text-white rounded-lg p-3">Enregistrer</button>
</form>
<?php require __DIR__.'/../includes/footer.php';?>
