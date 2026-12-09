<?php
require_once __DIR__ . '/../db.php';
$userId = require_user();
$stmt = $conn->prepare('SELECT product_name, price, quantity FROM cart WHERE user_id = ? ORDER BY id');
$stmt->bind_param('i', $userId);
$stmt->execute();
$result = $stmt->get_result();
$total = 0;
if ($result->num_rows === 0) { header('Location: cart.php'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProGear | Checkout</title>
    <link rel="stylesheet" href="../css/style.css?v=18">
</head>
<body>
<header class="header"><div class="logo"><a href="../index.html">ProGear</a></div></header>
<section class="category-header"><h1>Checkout</h1><p>Complete your order</p></section>
<main class="checkout-page">
    <div class="product-card"><div class="product-info">
        <h2>Order Summary</h2>
        <?php while ($item = $result->fetch_assoc()): $subtotal = (float)$item['price'] * (int)$item['quantity']; $total += $subtotal; ?>
            <p><?= e($item['product_name']); ?> × <?= (int)$item['quantity']; ?> — Rs. <?= number_format($subtotal, 2); ?></p>
        <?php endwhile; ?>
        <h2>Total: Rs. <?= number_format($total, 2); ?></h2>
    </div></div>
    <div class="product-card"><div class="product-info">
        <h2>Customer Details</h2>
        <form action="../routes/place-order.php" method="POST">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()); ?>">
            <p><label>Full Name</label><br><input type="text" name="name" maxlength="255" required></p>
            <p><label>Email</label><br><input type="email" name="email" maxlength="255" required></p>
            <p><label>Phone Number</label><br><input type="tel" name="phone" maxlength="50" required></p>
            <p><label>Delivery Address</label><br><textarea name="address" rows="4" maxlength="2000" required></textarea></p>
            <button type="submit" class="cart-btn">Place Order</button>
        </form>
    </div></div>
</main>
<footer class="footer"><p>© 2026 ProGear. All Rights Reserved.</p></footer>
</body>
</html>
