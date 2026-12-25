<?php
require __DIR__.'/../config/database.php';
require_once __DIR__.'/../includes/functions.php';
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT)?:0;
$statement=$conn->prepare('SELECT t.*,u.full_name FROM trips t JOIN users u ON u.id=t.driver_id WHERE t.id=?');
$statement->bind_param('i',$id);
$statement->execute();
$trip=$statement->get_result()->fetch_assoc();
$title=$trip?'Détail du trajet':'Trajet introuvable';
require __DIR__.'/../includes/header.php';
if(!$trip){http_response_code(404);?><p>Ce trajet n’existe pas.</p><?php require __DIR__.'/../includes/footer.php';exit;}
?>
<article class="max-w-2xl mx-auto bg-white border rounded-2xl p-7">
    <h1 class="text-3xl font-bold"><?=e($trip['departure_city'])?> → <?=e($trip['arrival_city'])?></h1>
    <p class="mt-4">Date : <?=e($trip['trip_date'])?> · Heure : <?=e(substr($trip['trip_hour'],0,5))?></p>
    <p>Conducteur : <?=e($trip['full_name'])?></p>
    <p>Prix : <?=e($trip['price'])?> DH</p>
    <p>Places disponibles : <?= (int)$trip['available_seats']?></p>
    <?php if(!empty($_SESSION['user_id'])&&(int)$_SESSION['user_id']!==(int)$trip['driver_id']&&(int)$trip['available_seats']>0):?>
        <form class="mt-6 flex gap-3 items-end" method="post" action="<?=e(app_url('/traitements/reserve.php'))?>">
            <?=csrf_field()?>
            <input type="hidden" name="trip_id" value="<?=$id?>">
            <label>Places<input class="block rounded-lg border-slate-300" type="number" name="seats" min="1" max="<?=(int)$trip['available_seats']?>" value="1" required></label>
            <button class="bg-emerald-700 text-white rounded-lg px-4 py-2">Réserver</button>
        </form>
    <?php elseif(empty($_SESSION['user_id'])):?>
        <a class="text-emerald-700" href="<?=e(app_url('/pages/login.php'))?>">Connectez-vous pour réserver</a>
    <?php endif;?>
</article>
<?php require __DIR__.'/../includes/footer.php';?>
