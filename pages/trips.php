<?php
require __DIR__.'/../config/database.php';
require_once __DIR__.'/../includes/functions.php';

$title='Trajets';
$from=trim($_GET['from']??'');
$to=trim($_GET['to']??'');
$date=trim($_GET['date']??'');
$sql="SELECT t.*,u.full_name FROM trips t JOIN users u ON u.id=t.driver_id WHERE t.available_seats>0 AND t.trip_date>=CURDATE()";
$types='';
$values=[];
if($from!==''){$sql.=' AND t.departure_city LIKE ?';$types.='s';$values[]='%'.$from.'%';}
if($to!==''){$sql.=' AND t.arrival_city LIKE ?';$types.='s';$values[]='%'.$to.'%';}
if($date!==''&&preg_match('/^\d{4}-\d{2}-\d{2}$/',$date)){$sql.=' AND t.trip_date=?';$types.='s';$values[]=$date;}
$sql.=' ORDER BY t.trip_date,t.trip_hour';
$statement=$conn->prepare($sql);
if($types!=='')$statement->bind_param($types,...$values);
$statement->execute();
$trips=$statement->get_result();
require __DIR__.'/../includes/header.php';
?>
<h1 class="text-3xl font-bold mb-6">Rechercher un trajet</h1>
<form class="bg-white border rounded-2xl p-5 grid md:grid-cols-4 gap-3 mb-6">
    <input class="rounded-lg border-slate-300" name="from" placeholder="Départ" value="<?=e($from)?>">
    <input class="rounded-lg border-slate-300" name="to" placeholder="Arrivée" value="<?=e($to)?>">
    <input class="rounded-lg border-slate-300" type="date" name="date" value="<?=e($date)?>">
    <button class="rounded-lg bg-emerald-700 text-white px-4 py-2">Rechercher</button>
</form>
<?php if($trips->num_rows===0):?><p class="rounded-xl bg-white border p-5 text-slate-600">Aucun trajet disponible pour cette recherche.</p><?php endif;?>
<div class="grid md:grid-cols-2 gap-4">
<?php while($trip=$trips->fetch_assoc()):?>
    <article class="bg-white border rounded-2xl p-5">
        <h2 class="font-bold text-xl"><?=e($trip['departure_city'])?> → <?=e($trip['arrival_city'])?></h2>
        <p class="text-slate-500 mt-2"><?=e($trip['trip_date'])?> · <?=e(substr($trip['trip_hour'],0,5))?></p>
        <p class="mt-2">Conducteur : <?=e($trip['full_name'])?></p>
        <p><?= (int)$trip['available_seats']?> place(s) · <?=e($trip['price'])?> DH</p>
        <a class="text-emerald-700 font-semibold" href="<?=e(app_url('/pages/trip.php?id='.(int)$trip['id']))?>">Voir le trajet →</a>
    </article>
<?php endwhile;?>
</div>
<?php require __DIR__.'/../includes/footer.php';?>
