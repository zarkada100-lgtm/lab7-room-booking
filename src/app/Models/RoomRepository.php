<?php
declare(strict_types=1);

namespace App\Models;

final class RoomRepository extends JsonRepository
{
    protected string $name = 'rooms';
}