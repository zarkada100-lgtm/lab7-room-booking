<h1><?= e($room['name']) ?></h1>
<p><?= e($room['description']) ?></p>
<p><a href="/bookings/create?room_id=<?= e($room['id']) ?>">Создать заявку</a></p>
<h2>Заявки на это помещение</h2>
<ul class="list">
  <?php foreach ($bookings as $booking): ?>
  <li><a href="/bookings/<?= e($booking['id']) ?>"><?= e($booking['title']) ?></a>
    (<?= e(str_replace('T', ' ', $booking['starts_at'])) ?>, <?= e(BOOKING_STATUSES[$booking['status']]) ?>)</li>
  <?php endforeach; ?>
</ul>
<a href="/rooms">Все помещения</a>
