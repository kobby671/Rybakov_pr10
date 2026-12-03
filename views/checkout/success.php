<section class="success-card">
    <span class="success-mark">✓</span>
    <h1>Заказ оформлен!</h1>
    <p>Номер заказа: <strong>#<?= e($order['id']) ?></strong></p>
    <p>Итоговая сумма: <strong><?= e(money((float) $order['total'])) ?></strong></p>
    <p>Способ доставки: <strong><?= e($order['delivery']['title']) ?></strong></p>
    <p class="muted">Контактные данные сохранены для учебного сценария.</p>
    <a class="button-link" href="/catalog">Вернуться в каталог</a>
</section>
