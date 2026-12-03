<?php
declare(strict_types=1);

namespace App\Models;

final class CheckoutData
{
    public function __construct(
        public readonly string $name,
        public readonly string $email,
        public readonly string $phone,
        public readonly string $address,
        public readonly string $deliveryId,
        public readonly string $comment
    ) {}
}
