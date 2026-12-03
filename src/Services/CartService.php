<?php
declare(strict_types=1);

namespace App\Services;

use App\Repositories\ProductRepository;

final class CartService
{
    public function __construct(private ProductRepository $products) {}

    public function add(int $productId, int $quantity = 1): bool
    {
        if ($quantity < 1 || $this->products->find($productId) === null) {
            return false;
        }
        $_SESSION['cart'] ??= [];
        $_SESSION['cart'][$productId] = (int) ($_SESSION['cart'][$productId] ?? 0) + $quantity;
        return true;
    }

    public function update(int $productId, int $quantity): bool
    {
        if ($quantity < 1 || $this->products->find($productId) === null) {
            return false;
        }
        $_SESSION['cart'] ??= [];
        if (!isset($_SESSION['cart'][$productId])) {
            return false;
        }
        $_SESSION['cart'][$productId] = $quantity;
        return true;
    }

    public function remove(int $productId): void
    {
        unset($_SESSION['cart'][$productId]);
    }

    public function clear(): void
    {
        $_SESSION['cart'] = [];
    }

    public function items(): array
    {
        $items = [];
        foreach ($_SESSION['cart'] ?? [] as $id => $quantity) {
            $product = $this->products->find((int) $id);
            if ($product === null || (int) $quantity < 1) {
                continue;
            }
            $items[] = [
                'product' => $product,
                'quantity' => (int) $quantity,
                'line_total' => $product->price * (int) $quantity,
            ];
        }
        return $items;
    }

    public function total(): float
    {
        return array_sum(array_map(static fn(array $item): float => $item['line_total'], $this->items()));
    }

    public function count(): int
    {
        return array_sum(array_map(static fn(array $item): int => $item['quantity'], $this->items()));
    }
}
