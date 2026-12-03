<section class="hero">
    <span class="eyebrow">Оформление заказа</span>
    <h1>Контактные данные и доставка</h1>
    <p>Сумма товаров: <strong><?= e(money($total)) ?></strong></p>
</section>
<?php if ($errors !== []): ?>
    <div class="alert"><strong>Проверьте форму:</strong><ul>
    <?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?>
    </ul></div>
<?php endif; ?>
<form class="form-card" method="post" action="/checkout" novalidate>
    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
    <label>Имя *
        <input name="name" value="<?= e($old['name'] ?? '') ?>" required maxlength="100">
        <?php if (isset($errors['name'])): ?><small><?= e($errors['name']) ?></small><?php endif; ?>
    </label>
    <label>Email *
        <input type="email" name="email" value="<?= e($old['email'] ?? '') ?>" required>
        <?php if (isset($errors['email'])): ?><small><?= e($errors['email']) ?></small><?php endif; ?>
    </label>
    <label>Телефон *
        <input name="phone" value="<?= e($old['phone'] ?? '') ?>" required maxlength="30">
        <?php if (isset($errors['phone'])): ?><small><?= e($errors['phone']) ?></small><?php endif; ?>
    </label>
    <label>Способ доставки *
        <select name="delivery" required>
            <option value="">Выберите способ</option>
            <?php foreach ($deliveries as $method): ?>
                <option value="<?= e($method['id']) ?>" <?= (($old['delivery'] ?? '') === $method['id']) ? 'selected' : '' ?>>
                    <?= e($method['title']) ?> — <?= e(money((float) $method['price'])) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['delivery'])): ?><small><?= e($errors['delivery']) ?></small><?php endif; ?>
    </label>
    <label>Адрес (обязателен для курьера)
        <input name="address" value="<?= e($old['address'] ?? '') ?>" maxlength="250">
        <?php if (isset($errors['address'])): ?><small><?= e($errors['address']) ?></small><?php endif; ?>
    </label>
    <label>Комментарий
        <textarea name="comment" rows="3" maxlength="500"><?= e($old['comment'] ?? '') ?></textarea>
        <?php if (isset($errors['comment'])): ?><small><?= e($errors['comment']) ?></small><?php endif; ?>
    </label>
    <button type="submit">Подтвердить заказ</button>
</form>
