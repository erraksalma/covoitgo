<?php
require __DIR__.'/../config/database.php';
require_once __DIR__.'/../includes/functions.php';
login_required();
$statement=$conn->prepare('SELECT * FROM trips WHERE driver_id=? ORDER BY trip_date DESC,trip_hour DESC');
$statement->bind_param('i',$_SESSION['user_id']);$statement->execute();
$trips=$statement->get_result();
$title='Mes trajets';require __DIR__.'/../includes/header.php';
?>
<h1 class="text-3xl font-bold mb-5">Mes trajets</h1>
<?php if($trips->num_rows===0):?><p class="rounded-xl bg-white border p-5 text-slate-600">Vous n’avez pas encore publié de trajet.</p><?php endif;?>
<div class="space-y-3">
<?php while($trip=$trips->fetch_assoc()):?>
    <article class="bg-white border rounded-xl p-5">
        <b><?=e($trip['departure_city'])?> → <?=e($trip['arrival_city'])?></b>
        <p><?=e($trip['trip_date'])?> · <?=e($trip['price'])?> DH · <?= (int)$trip['available_seats']?> places restantes</p>
        <div class="mt-3 flex gap-4">
            <a class="text-emerald-700 font-semibold" href="<?=e(app_url('/pages/edit-trip.php?id='.(int)$trip['id']))?>">Modifier</a>
            <form method="post" action="<?=e(app_url('/traitements/delete-trip.php'))?>" onsubmit="return confirm('Supprimer ce trajet ?')">
                <?=csrf_field()?>
                <input type="hidden" name="id" value="<?=(int)$trip['id']?>">
                <button class="text-red-600 font-semibold">Supprimer</button>
            </form>
        </div>
    </article>
<?php endwhile;?>
</div>
<?php require __DIR__.'/../includes/footer.php';?>
