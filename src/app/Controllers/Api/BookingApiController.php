<?php
declare(strict_types=1);

namespace App\Controllers\Api;

use App\Models\BookingRepository;
use App\Models\RoomRepository;
use App\Models\UserRepository;

final class BookingApiController
{
    public function __construct(
        private BookingRepository $bookings = new BookingRepository(),
        private RoomRepository $rooms = new RoomRepository(),
        private UserRepository $users = new UserRepository()
    ) {
    }

    public function index(): void
    {
        $items = $this->bookings->all();
        $filters = formFields($_GET, ['status', 'room_id', 'q']);
        if (isset($_GET['status']) && !isset(BOOKING_STATUSES[$filters['status']])) {
            json_error('Неизвестный статус', 422);
        }
        if (isset($_GET['room_id']) && (!ctype_digit($filters['room_id']) || (int) $filters['room_id'] < 1)) {
            json_error('Номер помещения должен быть положительным целым', 422);
        }
        json_response(array_values(array_filter($items, fn($item) =>
            ($filters['status'] === '' || $item['status'] === $filters['status'])
            && ($filters['room_id'] === '' || $item['room_id'] === (int) $filters['room_id'])
            && ($filters['q'] === '' || mb_stripos($item['title'], $filters['q']) !== false)
        )));
    }

    public function show(string $id): void
    {
        json_response($this->find($id));
    }

    public function store(): void
    {
        $data = $this->validate(json_input() + ['status' => 'new', 'user_id' => null]);
        $item = $this->bookings->add($data);
        header('Location: /api/bookings/' . $item['id']);
        json_response($item, 201);
    }

    public function update(string $id): void
    {
        $item = $this->find($id);
        $input = json_input();
        if ($_SERVER['REQUEST_METHOD'] === 'PATCH') {
            $input += $item;
        }
        $data = $this->validate($input + ['user_id' => null], $item['id']);
        json_response($this->bookings->update($item['id'], $data));
    }

    public function destroy(string $id): void
    {
        $item = $this->find($id);
        $this->bookings->delete($item['id']);
        no_content();
    }

    private function find(string $id): array
    {
        $item = ctype_digit($id) ? $this->bookings->find((int) $id) : null;
        if ($item === null) {
            json_error('Заявка не найдена', 404);
        }
        return $item;
    }

    private function validate(array $data, ?int $existingId = null): array
    {
        $errors = [];
        $title = is_string($data['title'] ?? null) ? trim($data['title']) : '';
        if (mb_strlen($title) < 3 || mb_strlen($title) > 120) {
            $errors['title'] = 'Название от 3 до 120 символов';
        }
        $roomId = $data['room_id'] ?? null;
        if (!is_int($roomId) || $this->rooms->find($roomId) === null) {
            $errors['room_id'] = 'Укажите номер существующего помещения';
        }
        $userId = $data['user_id'] ?? null;
        if ($userId !== null && (!is_int($userId) || $this->users->find($userId) === null)) {
            $errors['user_id'] = 'Укажите номер существующего пользователя или null';
        }
        $start = $data['starts_at'] ?? null;
        $end = $data['ends_at'] ?? null;
        if (!is_string($start) || !is_string($end) || !validPeriod($start, $end)) {
            $errors['period'] = 'Укажите начало и конец в формате YYYY-MM-DDTHH:mm';
        }
        $status = $data['status'] ?? null;
        if (!is_string($status) || !isset(BOOKING_STATUSES[$status])) {
            $errors['status'] = 'Статус: new, confirmed или cancelled';
        }
        if ($errors) {
            json_error('Ошибка проверки данных', 422, $errors);
        }
        $others = array_filter($this->bookings->all(), fn($item) => $item['id'] !== $existingId);
        if ($status !== 'cancelled' && !BookingRepository::isFree($others, $roomId, $start, $end)) {
            json_error('На это время помещение уже занято', 409);
        }
        return [
            'room_id' => $roomId, 'user_id' => $userId, 'title' => $title,
            'starts_at' => $start, 'ends_at' => $end, 'status' => $status,
        ];
    }
}
