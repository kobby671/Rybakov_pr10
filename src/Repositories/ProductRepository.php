<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Models\Product;

final class ProductRepository
{
    public function __construct(private string $file) {}

    /** @return Product[] */
    public function all(): array
    {
        $rows = json_decode((string) file_get_contents($this->file), true) ?: [];
        return array_map(
            static fn(array $row): Product => new Product(
                (int) $row['id'],
                (string) $row['name'],
                (float) $row['price'],
                (string) ($row['description'] ?? '')
            ),
            $rows
        );
    }

    public function find(int $id): ?Product
    {
        foreach ($this->all() as $product) {
            if ($product->id === $id) {
                return $product;
            }
        }
        return null;
    }
}
