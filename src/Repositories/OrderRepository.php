<?php
declare(strict_types=1);

namespace App\Repositories;

use RuntimeException;

final class OrderRepository
{
    public function __construct(private string $file) {}

    public function create(array $order): array
    {
        $orders = $this->all();
        $order['id'] = $this->nextId($orders);
        $order['created_at'] = date(DATE_ATOM);
        $orders[] = $order;

        $json = json_encode($orders, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $directory = dirname($this->file);
        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            throw new RuntimeException('Не удалось создать каталог заказов');
        }

        $temporary = $this->file . '.tmp';
        if (file_put_contents($temporary, $json, LOCK_EX) === false || !rename($temporary, $this->file)) {
            @unlink($temporary);
            throw new RuntimeException('Не удалось сохранить заказ');
        }
        return $order;
    }

    public function all(): array
    {
        if (!is_file($this->file)) {
            return [];
        }
        $decoded = json_decode((string) file_get_contents($this->file), true);
        return is_array($decoded) ? $decoded : [];
    }

    public function find(int $id): ?array
    {
        foreach ($this->all() as $order) {
            if ((int) ($order['id'] ?? 0) === $id) {
                return $order;
            }
        }
        return null;
    }

    private function nextId(array $orders): int
    {
        $ids = array_map(static fn(array $order): int => (int) ($order['id'] ?? 0), $orders);
        return ($ids === [] ? 1000 : max($ids)) + 1;
    }
}
