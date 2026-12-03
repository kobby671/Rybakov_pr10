<?php
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) return;
    $relative = substr($class, strlen($prefix));
    $file = BASE_PATH . '/src/' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) require $file;
});

use App\Repositories\DeliveryMethodRepository;
use App\Services\OrderValidator;

$dataset = json_decode((string) file_get_contents(BASE_PATH . '/dataset/order_cases.json'), true);
$validator = new OrderValidator(new DeliveryMethodRepository(BASE_PATH . '/dataset/delivery_methods.json'));
$failed = 0;

foreach ($dataset as $case) {
    $actual = $validator->validate($case['input'])['errors'] === [];
    $passed = $actual === $case['valid'];
    echo ($passed ? '[OK] ' : '[FAIL] ') . $case['case'] . PHP_EOL;
    if (!$passed) $failed++;
}

if ($failed > 0) {
    exit(1);
}
echo 'Все сценарии проверки формы пройдены.' . PHP_EOL;
