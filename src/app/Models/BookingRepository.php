<?php
declare(strict_types=1);

namespace App\Models;

final class BookingRepository extends JsonRepository
{
    protected string $name = 'bookings';
    private const FILE = BASE_PATH . '/storage/bookings.json';

    public function all(): array
    {
        $file = fopen(self::FILE, 'rb');
        if ($file === false) {
            throw new \RuntimeException('Не удалось открыть журнал заявок.');
        }
        try {
            if (!flock($file, LOCK_SH)) {
                throw new \RuntimeException('Не удалось прочитать журнал заявок.');
            }
            return json_decode(stream_get_contents($file), true, 512, JSON_THROW_ON_ERROR);
        } finally {
            fclose($file);
        }
    }

    public function find(int $id): ?array
    {
        foreach ($this->all() as $booking) {
            if ($booking['id'] === $id) {
                return $booking;
            }
        }
        return null;
    }

    public function byRoom(int $roomId): array
    {
        return array_filter($this->all(), fn($booking) => $booking['room_id'] === $roomId);
    }

    public static function isFree(array $bookings, int $roomId, string $start, string $end): bool
    {
        foreach ($bookings as $booking) {
            if ($booking['room_id'] === $roomId && $booking['status'] !== 'cancelled'
                && $start < $booking['ends_at'] && $end > $booking['starts_at']) {
                return false;
            }
        }
        return true;
    }

    public function addIfFree(array $data): bool
    {
        $file = fopen(self::FILE, 'r+');
        if ($file === false) {
            throw new \RuntimeException('Не удалось открыть журнал заявок для записи.');
        }
        try {
            if (!flock($file, LOCK_EX)) {
                throw new \RuntimeException('Не удалось заблокировать журнал.');
            }
            $bookings = json_decode(stream_get_contents($file), true, 512, JSON_THROW_ON_ERROR);
            if (!self::isFree($bookings, $data['room_id'], $data['starts_at'], $data['ends_at'])) {
                return false;
            }
            $bookings[] = ['id' => max([0, ...array_column($bookings, 'id')]) + 1] + $data + ['user_id' => null];
            $json = json_encode($bookings, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR) . "\n";
            rewind($file);
            if (fwrite($file, $json) !== strlen($json) || !ftruncate($file, strlen($json)) || !fflush($file)) {
                throw new \RuntimeException('Не удалось сохранить заявку.');
            }
            return true;
        } finally {
            fclose($file);
        }
    }
}
