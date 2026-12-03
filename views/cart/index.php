<h1>Корзина</h1>
<?php if ($items === []): ?>
    <section class="empty"><h2>Корзина пока пуста</h2><p>Добавьте товары из каталога.</p><a class="button-link" href="/catalog">Перейти в каталог</a></section>
<?php else: ?>
    <div class="card">
    <?php foreach ($items as $item): ?>
        <div class="cart-row">
            <div><strong><?= e($item['product']->name) ?></strong><div class="muted"><?= e(money($item['product']->price)) ?> за шт.</div></div>
            <form method="post" action="/cart/update" class="inline-form">
                <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="product_id" value="<?= e($item['product']->id) ?>">
                <input type="number" min="1" max="99" name="quantity" value="<?= e($item['quantity']) ?>">
                <button class="secondary" type="submit">Обновить</button>
            </form>
            <strong><?= e(money($item['line_total'])) ?></strong>
            <form method="post" action="/cart/remove">
                <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="product_id" value="<?= e($item['product']->id) ?>">
                <button class="danger" type="submit">Удалить</button>
            </form>
        </div>
    <?php endforeach; ?>
    <div class="total">Итого: <?= e(money($total)) ?></div>
    <a class="button-link" href="/checkout">Оформить заказ</a>
    </div>
<?php endif; ?>
