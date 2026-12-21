<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\BookingRepository;
use App\Models\RoomRepository;

final class RoomController
{
    public function __construct(
        private RoomRepository $rooms = new RoomRepository(),
        private BookingRepository $bookings = new BookingRepository()
    ) {
    }

    public function index(): void
    {
        $period = formFields($_GET, ['starts_at', 'ends_at']);
        $rooms = $this->rooms->all();
        $error = '';
        if ($period['starts_at'] !== '' || $period['ends_at'] !== '') {
            if (!validPeriod($period['starts_at'], $period['ends_at'])) {
                $error = 'Укажите начало и конец. Конец должен быть позже начала.';
                http_response_code(422);
            } else {
                $bookings = $this->bookings->all();
                $rooms = array_filter($rooms, fn($room) => BookingRepository::isFree(
                    $bookings, $room['id'], $period['starts_at'], $period['ends_at']
                ));
            }
        }
        view('rooms/index', ['title' => 'Помещения', 'rooms' => $rooms, 'period' => $period, 'error' => $error]);
    }

    public function show(string $id): void
    {
        $room = ctype_digit($id) ? $this->rooms->find((int) $id) : null;
        if ($room === null) {
            notFound();
        }
        view('rooms/show', [
            'title' => $room['name'], 'room' => $room,
            'bookings' => $this->bookings->byRoom($room['id']),
        ]);
    }
}
