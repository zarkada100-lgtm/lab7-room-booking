<?php
// routes/web.php - таблица маршрутов приложения: «какой адрес - какой контроллер и метод».
// Переменная $router создаётся в public/index.php.

use App\Controllers\HomeController;
use App\Controllers\RoomController;
use App\Controllers\BookingController;

$router->get('/', [HomeController::class, 'index']);

$router->get('/bookings', [BookingController::class, 'index']);
$router->get('/bookings/create', [BookingController::class, 'create']);   // ВАЖНО: раньше, чем /bookings/{id}
$router->post('/bookings', [BookingController::class, 'store']);
$router->get('/bookings/{id}', [BookingController::class, 'show']);

$router->get('/rooms', [RoomController::class, 'index']);
$router->get('/rooms/{id}', [RoomController::class, 'show']);


use App\Controllers\Api\BookingApiController;
use App\Controllers\Api\RoomApiController;
use App\Controllers\Api\UserApiController;
// ---------- REST API (все адреса начинаются с /api, ответы в формате JSON) ----------
$router->get('/api/bookings', [BookingApiController::class, 'index']);
$router->post('/api/bookings', [BookingApiController::class, 'store']);
$router->get('/api/bookings/{id}', [BookingApiController::class, 'show']);
$router->put('/api/bookings/{id}', [BookingApiController::class, 'update']);
$router->patch('/api/bookings/{id}', [BookingApiController::class, 'update']);
$router->delete('/api/bookings/{id}', [BookingApiController::class, 'destroy']);

$router->get('/api/rooms', [RoomApiController::class, 'index']);
$router->post('/api/rooms', [RoomApiController::class, 'store']);
$router->get('/api/rooms/{id}', [RoomApiController::class, 'show']);
$router->put('/api/rooms/{id}', [RoomApiController::class, 'update']);
$router->patch('/api/rooms/{id}', [RoomApiController::class, 'update']);
$router->delete('/api/rooms/{id}', [RoomApiController::class, 'destroy']);
$router->get('/api/rooms/{id}/bookings', [RoomApiController::class, 'bookings']);

$router->get('/api/users', [UserApiController::class, 'index']);
$router->post('/api/users', [UserApiController::class, 'store']);
$router->get('/api/users/{id}', [UserApiController::class, 'show']);
$router->put('/api/users/{id}', [UserApiController::class, 'update']);
$router->patch('/api/users/{id}', [UserApiController::class, 'update']);
$router->delete('/api/users/{id}', [UserApiController::class, 'destroy']);
