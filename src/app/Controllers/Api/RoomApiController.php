<?php
// app/Controllers/Api/RoomApiController.php - REST API ресурса «помещения» (/api/rooms).

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Models\RoomRepository;
use App\Models\BookingRepository;

final class RoomApiController
{
    private RoomRepository $rooms;
    private BookingRepository $bookings;

    public function __construct()
    {
        $this->rooms = new RoomRepository();
        $this->bookings = new BookingRepository();
    }

    // GET /api/rooms
    public function index(): void
    {
        json_response($this->rooms->all());
    }

    // GET /api/rooms/2
    public function show(string $id): void
    {
        $room = (ctype_digit($id) ? $this->rooms->find((int) $id) : null);
        if ($room === null) {
            json_error('Помещение не найдено', 404);
        }
        json_response($room);
    }

    // GET /api/rooms/2/bookings - вложенный ресурс: заявки помещения
    public function bookings(string $id): void
    {
        if ((ctype_digit($id) ? $this->rooms->find((int) $id) : null) === null) {
            json_error('Помещение не найдено', 404);
        }
        json_response(array_values($this->bookings->byRoom((int) $id)));
    }

    // POST /api/rooms
    public function store(): void
    {
        $data = json_input();
        $errors = $this->validate($data);
        if ($errors) {
            json_error('Ошибка проверки данных', 422, $errors);
        }

        $room = $this->rooms->add($this->clean($data));
        header('Location: /api/rooms/' . $room['id']);
        json_response($room, 201);
    }

    // PUT или PATCH /api/rooms/2
    public function update(string $id): void
    {
        $room = (ctype_digit($id) ? $this->rooms->find((int) $id) : null);
        if ($room === null) {
            json_error('Помещение не найдено', 404);
        }

        $data = json_input();
        if ($_SERVER['REQUEST_METHOD'] === 'PATCH') {
            $data += $room;
        }
        $errors = $this->validate($data);
        if ($errors) {
            json_error('Ошибка проверки данных', 422, $errors);
        }

        json_response($this->rooms->update($room['id'], $this->clean($data)));
    }

    // DELETE /api/rooms/2
    public function destroy(string $id): void
    {
        if ((ctype_digit($id) ? $this->rooms->find((int) $id) : null) === null) {
            json_error('Помещение не найдено', 404);
        }
        if ($this->bookings->byRoom((int) $id)) {
            // Нельзя удалить проект, у которого есть задачи: 409 Conflict («конфликт с текущим состоянием»)
            json_error('У помещения есть заявки', 409);
        }
        $this->rooms->delete((int) $id);
        no_content();
    }

    private function clean(array $data): array
    {
        return [
            'name'       => trim($data['name']),
            'description' => trim((string) ($data['description'] ?? '')),
        ];
    }

    private function validate(array $data): array
    {
        $errors = [];
        if (!is_string($data['name'] ?? null) || mb_strlen(trim($data['name'])) < 3) {
            $errors['name'] = 'Название - не короче 3 символов';
        }
        if (array_key_exists('description', $data) && !is_string($data['description'])) {
            $errors['description'] = 'Описание должно быть строкой';
        }
        return $errors;
    }
}
