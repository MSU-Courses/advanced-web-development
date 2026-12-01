<?php $products = require __DIR__ . '/products.php'; ?>

<h1>Каталог</h1>
<?php foreach ($products as $id => $product): ?>
    <form method="post" action="add_to_cart.php">
        <?= htmlspecialchars($product['name']) ?> - <?= $product['price'] ?> лей
        <input type="hidden" name="product_id" value="<?= $id ?>">
        <input type="number" name="quantity" value="1" min="1">
        <button type="submit">В корзину</button>
    </form>
<?php endforeach; ?>
<p><a href="cart.php">Корзина</a></p>
