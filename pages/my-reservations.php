<?php
require __DIR__.'/../config/database.php';
require_once __DIR__.'/../includes/functions.php';
login_required();
$statement=$conn->prepare('SELECT r.id,r.seats_reserved,r.status,t.departure_city,t.arrival_city,t.trip_date FROM reservations r JOIN trips t ON t.id=r.trip_id WHERE r.passenger_id=? ORDER BY r.id DESC');
$statement->bind_param('i',$_SESSION['user_id']);$statement->execute();
$reservations=$statement->get_result();
$title='Mes réservations';require __DIR__.'/../includes/header.php';
?>
<h1 class="text-3xl font-bold mb-5">Mes réservations</h1>
<?php if($reservations->num_rows===0):?><p class="rounded-xl bg-white border p-5 text-slate-600">Vous n’avez pas encore réservé de trajet.</p><?php endif;?>
<div class="space-y-3">
<?php while($reservation=$reservations->fetch_assoc()):?>
    <article class="bg-white border rounded-xl p-5">
        <b><?=e($reservation['departure_city'])?> → <?=e($reservation['arrival_city'])?></b>
        <p><?=e($reservation['trip_date'])?> · <?= (int)$reservation['seats_reserved']?> place(s) · <?=e($reservation['status'])?></p>
        <?php if($reservation['status']==='pending'):?>
            <form class="mt-2" method="post" action="<?=e(app_url('/traitements/cancel.php'))?>">
                <?=csrf_field()?>
                <input type="hidden" name="id" value="<?=(int)$reservation['id']?>">
                <button class="text-red-600">Annuler la réservation</button>
            </form>
        <?php endif;?>
    </article>
<?php endwhile;?>
</div>
<?php require __DIR__.'/../includes/footer.php';?>
