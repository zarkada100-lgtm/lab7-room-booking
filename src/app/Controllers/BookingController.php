<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\BookingRepository;
use App\Models\RoomRepository;

final class BookingController
{
    public function __construct(
        private BookingRepository $bookings = new BookingRepository(),
        private RoomRepository $rooms = new RoomRepository()
    ) {
    }

    public function index(): void
    {
        $status = is_string($_GET['status'] ?? null) ? $_GET['status'] : '';
        $bookings = $this->bookings->all();
        if (isset(BOOKING_STATUSES[$status])) {
            $bookings = array_filter($bookings, fn($booking) => $booking['status'] === $status);
        }
        $notice = $_SESSION['notice'] ?? '';
        unset($_SESSION['notice']);
        view('bookings/index', [
            'title' => 'Заявки', 'bookings' => $bookings, 'status' => $status,
            'rooms' => array_column($this->rooms->all(), 'name', 'id'), 'notice' => $notice,
        ]);
    }

    public function show(string $id): void
    {
        $booking = ctype_digit($id) ? $this->bookings->find((int) $id) : null;
        if ($booking === null) {
            notFound();
        }
        view('bookings/show', [
            'title' => $booking['title'], 'booking' => $booking,
            'room' => $this->rooms->find($booking['room_id']),
        ]);
    }

    public function create(): void
    {
        $this->form(formFields($_GET, ['room_id', 'starts_at', 'ends_at']));
    }

    public function store(): void
    {
        $old = formFields($_POST, ['title', 'room_id', 'starts_at', 'ends_at']);
        $roomId = filter_var($old['room_id'], FILTER_VALIDATE_INT);
        $errors = [];
        if (mb_strlen($old['title']) < 3 || mb_strlen($old['title']) > 120) {
            $errors['title'] = 'Введите название от 3 до 120 символов.';
        }
        if ($roomId === false || $this->rooms->find($roomId) === null) {
            $errors['room_id'] = 'Выберите помещение.';
        }
        if (!validPeriod($old['starts_at'], $old['ends_at'])) {
            $errors['period'] = 'Укажите начало и конец. Конец должен быть позже начала.';
        }
        if (!$errors && !$this->bookings->addIfFree([
            'title' => $old['title'], 'room_id' => $roomId,
            'starts_at' => $old['starts_at'], 'ends_at' => $old['ends_at'], 'status' => 'new',
        ])) {
            $errors['period'] = 'На это время помещение уже занято.';
        }
        if ($errors) {
            http_response_code(422);
            $this->form($old, $errors);
            return;
        }
        $_SESSION['notice'] = 'Заявка создана.';
        redirect('/bookings');
    }

    private function form(array $old, array $errors = []): void
    {
        view('bookings/create', [
            'title' => 'Новая заявка', 'rooms' => $this->rooms->all(),
            'old' => $old, 'errors' => $errors,
        ]);
    }
}
