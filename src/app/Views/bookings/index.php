<h1>Заявки на бронирование</h1>
<?php if ($notice !== ''): ?><p class="card" role="status"><?= e($notice) ?></p><?php endif; ?>
<p class="filters">
  <a href="/bookings">Все</a>
  <?php foreach (BOOKING_STATUSES as $key => $label): ?>
    <a class="<?= $status === $key ? 'active' : '' ?>" href="/bookings?status=<?= e($key) ?>"><?= e($label) ?></a>
  <?php endforeach; ?>
</p>
<?php if (!$bookings): ?><p class="empty">Заявок нет.</p><?php else: ?>
<table>
  <thead><tr><th>Мероприятие</th><th>Помещение</th><th>Начало</th><th>Статус</th></tr></thead>
  <tbody>
    <?php foreach ($bookings as $booking): ?>
    <tr>
      <td><a href="/bookings/<?= e($booking['id']) ?>"><?= e($booking['title']) ?></a></td>
      <td><?= e($rooms[$booking['room_id']] ?? '') ?></td>
      <td><?= e(str_replace('T', ' ', $booking['starts_at'])) ?></td>
      <td><?= e(BOOKING_STATUSES[$booking['status']]) ?></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>
