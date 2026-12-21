<?php
// app/Controllers/HomeController.php - контроллер главной страницы.

declare(strict_types=1);

namespace App\Controllers;

use App\Models\RoomRepository;
use App\Models\BookingRepository;

final class HomeController
{
    // GET /
    public function index(): void
    {
        $bookings = (new BookingRepository())->all();
        $rooms = (new RoomRepository())->all();

        // Считаем, сколько заявок в каждом статусе
        $byStatus = ['new' => 0, 'confirmed' => 0, 'cancelled' => 0];
        foreach ($bookings as $booking) {
            $byStatus[$booking['status']]++;
        }

        view('home', [
            'title'         => 'Главная',
            'total'         => count($bookings),
            'byStatus'      => $byStatus,
            'roomsCount' => count($rooms),
        ]);
    }
}
