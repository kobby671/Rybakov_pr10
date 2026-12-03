<?php
declare(strict_types=1);

namespace App\Repositories;

final class DeliveryMethodRepository
{
    public function __construct(private string $file) {}

    public function all(): array
    {
        $data = json_decode((string) file_get_contents($this->file), true);
        return is_array($data) ? $data : [];
    }

    public function find(string $id): ?array
    {
        foreach ($this->all() as $method) {
            if (($method['id'] ?? null) === $id) {
                return $method;
            }
        }
        return null;
    }
}
