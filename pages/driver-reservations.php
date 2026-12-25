<?php
require __DIR__.'/../config/database.php';
require_once __DIR__.'/../includes/functions.php';
login_required();
$statement=$conn->prepare('SELECT r.seats_reserved,r.status,u.full_name,t.departure_city,t.arrival_city,t.trip_date FROM reservations r JOIN trips t ON t.id=r.trip_id JOIN users u ON u.id=r.passenger_id WHERE t.driver_id=? ORDER BY r.id DESC');
$statement->bind_param('i',$_SESSION['user_id']);$statement->execute();
$reservations=$statement->get_result();
$title='Demandes reçues';require __DIR__.'/../includes/header.php';
?>
<h1 class="text-3xl font-bold mb-5">Réservations reçues</h1>
<?php if($reservations->num_rows===0):?><p class="rounded-xl bg-white border p-5 text-slate-600">Vous n’avez pas encore reçu de réservation.</p><?php endif;?>
<div class="space-y-3">
<?php while($reservation=$reservations->fetch_assoc()):?>
    <article class="bg-white border rounded-xl p-5">
        <b><?=e($reservation['departure_city'])?> → <?=e($reservation['arrival_city'])?></b>
        <p class="mt-2"><?=e($reservation['full_name'])?> · <?= (int)$reservation['seats_reserved']?> place(s) · <?=e($reservation['status'])?></p>
        <p class="text-sm text-slate-500"><?=e($reservation['trip_date'])?></p>
    </article>
<?php endwhile;?>
</div>
<?php require __DIR__.'/../includes/footer.php';?>
