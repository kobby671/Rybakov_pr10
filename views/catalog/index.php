<section class="hero">
    <span class="eyebrow">Практическая работа №10</span>
    <h1>Каталог товаров</h1>
    <p>Выберите товары, добавьте их в корзину и оформите учебный заказ.</p>
</section>
<div class="product-grid">
<?php foreach ($products as $product): ?>
    <article class="card">
        <h2><?= e($product->name) ?></h2>
        <p class="muted"><?= e($product->description) ?></p>
        <strong class="price"><?= e(money($product->price)) ?></strong>
        <form method="post" action="/cart/add">
            <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="product_id" value="<?= e($product->id) ?>">
            <button type="submit">В корзину</button>
        </form>
    </article>
<?php endforeach; ?>
</div>
