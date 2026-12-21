<h1>Новая заявка</h1>
<form class="form card" action="/bookings" method="post" novalidate>
  <label for="title">Название мероприятия</label>
  <input id="title" name="title" value="<?= e($old['title'] ?? '') ?>" maxlength="120">
  <?php if (isset($errors['title'])): ?><p class="error"><?= e($errors['title']) ?></p><?php endif; ?>
  <label for="room_id">Помещение</label>
  <select id="room_id" name="room_id">
    <option value="">Выберите помещение</option>
    <?php foreach ($rooms as $room): ?>
      <option value="<?= e($room['id']) ?>" <?= ($old['room_id'] ?? '') === (string) $room['id'] ? 'selected' : '' ?>><?= e($room['name']) ?></option>
    <?php endforeach; ?>
  </select>
  <?php if (isset($errors['room_id'])): ?><p class="error"><?= e($errors['room_id']) ?></p><?php endif; ?>
  <label for="starts_at">Начало</label>
  <input id="starts_at" name="starts_at" type="datetime-local" value="<?= e($old['starts_at'] ?? '') ?>">
  <label for="ends_at">Конец</label>
  <input id="ends_at" name="ends_at" type="datetime-local" value="<?= e($old['ends_at'] ?? '') ?>">
  <?php if (isset($errors['period'])): ?><p class="error"><?= e($errors['period']) ?></p><?php endif; ?>
  <p><button class="btn" type="submit">Создать заявку</button></p>
</form>
