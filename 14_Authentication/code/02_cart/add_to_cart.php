<?php

session_start();

$products = require __DIR__ . '/products.php';

$productId = (int) ($_POST['product_id'] ?? 0);
$quantity = max(1, (int) ($_POST['quantity'] ?? 1));

// Товар должен существовать в каталоге
if (!isset($products[$productId])) {
   header("Location: catalog.php");
   exit;
}

// Инициализация корзины при первом добавлении
if (!isset($_SESSION['cart'])) {
   $_SESSION['cart'] = [];
}

// Добавление товара или обновление количества, если товар уже присутствует
if (isset($_SESSION['cart'][$productId])) {
   $_SESSION['cart'][$productId]['quantity'] += $quantity;
} else {
   $_SESSION['cart'][$productId] = [
      'name' => $products[$productId]['name'],
      'price' => $products[$productId]['price'],
      'quantity' => $quantity
   ];
}

// Flash-сообщение для страницы корзины
$_SESSION['flash'] = "Товар успешно добавлен в корзину.";

// Перенаправление на страницу корзины
header("Location: cart.php");
exit;
