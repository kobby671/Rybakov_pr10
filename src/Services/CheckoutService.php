<?php
declare(strict_types=1);

namespace App\Services;

use App\Repositories\DeliveryMethodRepository;
use App\Repositories\OrderRepository;
use RuntimeException;

final class CheckoutService
{
    private OrderValidator $validator;

    public function __construct(
        private DeliveryMethodRepository $deliveries,
        private OrderRepository $orders,
        private CartService $cart
    ) {
        $this->validator = new OrderValidator($deliveries);
    }

    public function validate(array $input): array
    {
        return $this->validator->validate($input);
    }

    public function createOrder(object $data): array
    {
        $items = $this->cart->items();
        if ($items === []) {
            throw new RuntimeException('Корзина пуста');
        }

        $delivery = $this->deliveries->find($data->deliveryId);
        if ($delivery === null) {
            throw new RuntimeException('Способ доставки не найден');
        }

        $orderItems = [];
        foreach ($items as $item) {
            $orderItems[] = [
                'product_id' => $item['product']->id,
                'product_name' => $item['product']->name,
                'price' => $item['product']->price,
                'quantity' => $item['quantity'],
                'line_total' => $item['line_total'],
            ];
        }

        $order = $this->orders->create([
            'customer' => [
                'name' => $data->name,
                'email' => $data->email,
                'phone' => $data->phone,
            ],
            'delivery' => [
                'id' => $delivery['id'],
                'title' => $delivery['title'],
                'price' => (float) $delivery['price'],
            ],
            'address' => $data->address,
            'comment' => $data->comment,
            'items' => $orderItems,
            'total' => $this->cart->total() + (float) $delivery['price'],
        ]);
        $this->cart->clear();
        return $order;
    }

    public function findOrder(int $id): ?array
    {
        return $this->orders->find($id);
    }
}
