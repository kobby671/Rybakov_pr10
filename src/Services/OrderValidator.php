<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\CheckoutData;
use App\Repositories\DeliveryMethodRepository;

final class OrderValidator
{
    public function __construct(private DeliveryMethodRepository $deliveries) {}

    public function validate(array $input): array
    {
        $name = trim((string) ($input['name'] ?? ''));
        $email = trim((string) ($input['email'] ?? ''));
        $phone = trim((string) ($input['phone'] ?? ''));
        $address = trim((string) ($input['address'] ?? ''));
        $delivery = trim((string) ($input['delivery'] ?? ''));
        $comment = trim((string) ($input['comment'] ?? ''));

        $errors = [];
        if ($name === '') {
            $errors['name'] = 'Укажите имя.';
        } elseif (strlen($name) > 100) {
            $errors['name'] = 'Имя должно быть не длиннее 100 символов.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Укажите корректный email.';
        }

        if ($phone === '') {
            $errors['phone'] = 'Укажите телефон для связи.';
        } elseif (strlen($phone) > 30) {
            $errors['phone'] = 'Телефон слишком длинный.';
        }

        $method = $this->deliveries->find($delivery);
        if ($method === null) {
            $errors['delivery'] = 'Выберите доступный способ доставки.';
        } elseif ($delivery === 'courier' && $address === '') {
            $errors['address'] = 'Для курьерской доставки укажите адрес.';
        }

        if (strlen($comment) > 500) {
            $errors['comment'] = 'Комментарий должен быть не длиннее 500 символов.';
        }

        if ($errors !== []) {
            return ['errors' => $errors, 'data' => null];
        }

        return [
            'errors' => [],
            'data' => new CheckoutData($name, $email, $phone, $address, $delivery, $comment),
        ];
    }
}
