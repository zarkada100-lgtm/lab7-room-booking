<h1>Помещения</h1>
<form class="form card" method="get" action="/rooms">
  <label for="starts_at">Начало</label>
  <input id="starts_at" name="starts_at" type="datetime-local" value="<?= e($period['starts_at']) ?>" required>
  <label for="ends_at">Конец</label>
  <input id="ends_at" name="ends_at" type="datetime-local" value="<?= e($period['ends_at']) ?>" required>
  <?php if ($error !== ''): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
  <p><button class="btn">Найти свободные</button> <a href="/rooms">Сбросить</a></p>
</form>
<?php if (!$rooms): ?><p class="empty">На это время свободных помещений нет.</p><?php endif; ?>
<div class="grid">
  <?php foreach ($rooms as $room): ?>
  <section class="card">
    <h2><a href="/rooms/<?= e($room['id']) ?>"><?= e($room['name']) ?></a></h2>
    <p><?= e($room['description']) ?></p>
    <a href="/bookings/create?<?= e(http_build_query(['room_id' => $room['id']] + $period)) ?>">Создать заявку</a>
  </section>
  <?php endforeach; ?>
</div>
