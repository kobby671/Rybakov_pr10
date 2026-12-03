<?php
declare(strict_types=1);

session_start();

define('BASE_PATH', dirname(__DIR__));

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $file = BASE_PATH . '/src/' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

require BASE_PATH . '/src/Support/helpers.php';

use App\Controllers\CartController;
use App\Controllers\CatalogController;
use App\Controllers\CheckoutController;
use App\Core\Router;
use App\Repositories\DeliveryMethodRepository;
use App\Repositories\OrderRepository;
use App\Repositories\ProductRepository;
use App\Services\CartService;
use App\Services\CheckoutService;

$router = new Router();

$productRepository = new ProductRepository(BASE_PATH . '/data/products.json');
$deliveryRepository = new DeliveryMethodRepository(BASE_PATH . '/dataset/delivery_methods.json');
$orderRepository = new OrderRepository(BASE_PATH . '/dataset/orders_seed.json');
$cartService = new CartService($productRepository);
$checkoutService = new CheckoutService($deliveryRepository, $orderRepository, $cartService);

$catalogController = new CatalogController($productRepository);
$cartController = new CartController($cartService);
$checkoutController = new CheckoutController($checkoutService, $deliveryRepository, $cartService);

$router->get('/', [$catalogController, 'index']);
$router->get('/catalog', [$catalogController, 'index']);
$router->post('/cart/add', [$cartController, 'add']);
$router->get('/cart', [$cartController, 'index']);
$router->post('/cart/update', [$cartController, 'update']);
$router->post('/cart/remove', [$cartController, 'remove']);
$router->get('/checkout', [$checkoutController, 'form']);
$router->post('/checkout', [$checkoutController, 'submit']);
$router->get('/checkout/success', [$checkoutController, 'success']);

try {
    $router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
} catch (Throwable $exception) {
    http_response_code(500);
    error_log((string) $exception);
    render('errors/500', ['message' => 'Не удалось обработать запрос. Попробуйте позже.']);
}
