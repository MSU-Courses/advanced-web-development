<?php session_start(); ?>

<?php
if (isset($_SESSION['flash'])) {
    echo "<div class='alert'>" . htmlspecialchars($_SESSION['flash']) . "</div>";
    unset($_SESSION['flash']);  // Удаление после показа
}
?>

<h1>Корзина</h1>
<?php if (!empty($_SESSION['cart'])): ?>
    <?php foreach ($_SESSION['cart'] as $productId => $item): ?>
        <p><?= htmlspecialchars($item['name']) ?> - <?= (int)$item['quantity'] ?> шт. по <?= (float)$item['price'] ?> лей</p>
    <?php endforeach; ?>
<?php else: ?>
    <p>Корзина пуста.</p>
<?php endif; ?>
<p><a href="catalog.php">Каталог</a></p>
