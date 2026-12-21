<h1><?= e($booking['title']) ?></h1>
<div class="card">
  <dl class="meta">
    <dt>Заявка</dt><dd>№<?= e($booking['id']) ?></dd>
    <dt>Помещение</dt><dd><a href="/rooms/<?= e($room['id']) ?>"><?= e($room['name']) ?></a></dd>
    <dt>Начало</dt><dd><?= e(str_replace('T', ' ', $booking['starts_at'])) ?></dd>
    <dt>Конец</dt><dd><?= e(str_replace('T', ' ', $booking['ends_at'])) ?></dd>
    <dt>Статус</dt><dd><?= e(BOOKING_STATUSES[$booking['status']]) ?></dd>
  </dl>
</div>
<a href="/bookings">Все заявки</a>
