<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\DeliveryMethodRepository;
use App\Services\CartService;
use App\Services\CheckoutService;

final class CheckoutController
{
    public function __construct(
        private CheckoutService $checkout,
        private DeliveryMethodRepository $deliveries,
        private CartService $cart
    ) {}

    public function form(): void
    {
        if ($this->cart->count() === 0) {
            redirect('/cart');
        }
        render('checkout/form', [
            'errors' => [],
            'old' => [],
            'deliveries' => $this->deliveries->all(),
            'total' => $this->cart->total(),
        ]);
    }

    public function submit(): void
    {
        if (!csrf_is_valid()) {
            http_response_code(400);
            render('errors/400', ['message' => 'Сессия формы устарела. Обновите страницу.']);
            return;
        }
        if ($this->cart->count() === 0) {
            redirect('/cart');
        }

        $input = [
            'name' => $_POST['name'] ?? '',
            'email' => $_POST['email'] ?? '',
            'phone' => $_POST['phone'] ?? '',
            'address' => $_POST['address'] ?? '',
            'delivery' => $_POST['delivery'] ?? '',
            'comment' => $_POST['comment'] ?? '',
        ];
        $result = $this->checkout->validate($input);

        if ($result['errors'] !== []) {
            render('checkout/form', [
                'errors' => $result['errors'],
                'old' => $input,
                'deliveries' => $this->deliveries->all(),
                'total' => $this->cart->total(),
            ]);
            return;
        }

        $order = $this->checkout->createOrder($result['data']);
        redirect('/checkout/success?id=' . (int) $order['id']);
    }

    public function success(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $order = $id ? $this->checkout->findOrder((int) $id) : null;
        if ($order === null) {
            http_response_code(404);
            render('errors/404');
            return;
        }
        render('checkout/success', ['order' => $order]);
    }
}
