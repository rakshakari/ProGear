<?php
require_once __DIR__ . '/../db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ../pages/cart.php'); exit; }
$userId = require_user();
csrf_check();
$cartId = filter_var($_POST['cart_id'] ?? null, FILTER_VALIDATE_INT);
if (!$cartId || $cartId < 1) { $_SESSION['cart_error'] = 'Invalid cart item.'; header('Location: ../pages/cart.php'); exit; }
$stmt = $conn->prepare('DELETE FROM cart WHERE id = ? AND user_id = ?');
$stmt->bind_param('ii', $cartId, $userId);
$stmt->execute();
$_SESSION['cart_message'] = $stmt->affected_rows ? 'Item removed from your cart.' : 'Cart item not found.';
header('Location: ../pages/cart.php');
exit;
