<?php
require_once __DIR__ . '/../db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.html');
    exit;
}
$userId = require_user();
csrf_check();
$productId = filter_var($_POST['product_id'] ?? null, FILTER_VALIDATE_INT);
if (!$productId || $productId < 1) {
    $_SESSION['cart_error'] = 'Please select a valid product.';
    header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '../index.html'));
    exit;
}

$stmt = $conn->prepare('SELECT id, name, price, image, stock FROM products WHERE id = ?');
$stmt->bind_param('i', $productId);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
if (!$product) {
    $_SESSION['cart_error'] = 'Product not found.';
    header('Location: ../index.html');
    exit;
}

$stmt = $conn->prepare('SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?');
$stmt->bind_param('ii', $userId, $productId);
$stmt->execute();
$existing = $stmt->get_result()->fetch_assoc();
$newQuantity = (int)($existing['quantity'] ?? 0) + 1;
if ($newQuantity > (int)$product['stock']) {
    $_SESSION['cart_error'] = 'The requested quantity is not available in stock.';
    header('Location: ../pages/cart.php');
    exit;
}

if ($existing) {
    $stmt = $conn->prepare('UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?');
    $stmt->bind_param('iii', $newQuantity, $existing['id'], $userId);
} else {
    $stmt = $conn->prepare('INSERT INTO cart (user_id, product_id, product_name, price, quantity, image) VALUES (?, ?, ?, ?, 1, ?)');
    $stmt->bind_param('iisds', $userId, $product['id'], $product['name'], $product['price'], $product['image']);
}
$stmt->execute();
$_SESSION['cart_message'] = 'Product added to your cart.';
header('Location: ../pages/cart.php');
exit;
