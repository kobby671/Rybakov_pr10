<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Services\CartService;

final class CartController
{
    public function __construct(private CartService $cart) {}

    public function index(): void
    {
        render('cart/index', ['items' => $this->cart->items(), 'total' => $this->cart->total()]);
    }

    public function add(): void
    {
        if (!csrf_is_valid()) {
            http_response_code(400);
            render('errors/400', ['message' => 'Обновите страницу и повторите действие.']);
            return;
        }
        $this->cart->add((int) ($_POST['product_id'] ?? 0), max(1, (int) ($_POST['quantity'] ?? 1)));
        redirect('/cart');
    }

    public function update(): void
    {
        if (!csrf_is_valid()) {
            http_response_code(400);
            render('errors/400', ['message' => 'Обновите страницу и повторите действие.']);
            return;
        }
        $this->cart->update((int) ($_POST['product_id'] ?? 0), (int) ($_POST['quantity'] ?? 0));
        redirect('/cart');
    }

    public function remove(): void
    {
        if (!csrf_is_valid()) {
            http_response_code(400);
            render('errors/400', ['message' => 'Обновите страницу и повторите действие.']);
            return;
        }
        $this->cart->remove((int) ($_POST['product_id'] ?? 0));
        redirect('/cart');
    }
}
