<?php

require_once __DIR__ . '/../db.php';

// Ensure customer is logged in
$user = require_user();

// Get order ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    http_response_code(404);
    exit('Order not found.');
}

// Retrieve only the logged-in customer's order
$stmt = $conn->prepare(
    "SELECT * FROM orders
     WHERE id = ? AND user_id = ?"
);

$stmt->bind_param("ii", $id, $user);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    exit('Order not found.');
}

$order = $result->fetch_assoc();

// Retrieve normalized order items
$itemStmt = $conn->prepare(
    "SELECT product_name, quantity, unit_price
     FROM order_items
     WHERE order_id = ?"
);

$itemStmt->bind_param("i", $id);
$itemStmt->execute();

$itemResult = $itemStmt->get_result();

$items = [];

while ($item = $itemResult->fetch_assoc()) {
    $items[] = $item;
}

// Support older orders that used the JSON items column
if (empty($items) && !empty($order['items'])) {

    $legacyItems = json_decode($order['items'], true);

    if (is_array($legacyItems)) {
        foreach ($legacyItems as $item) {

            $items[] = [
                'product_name' => $item['name'] ?? 'Product',
                'quantity' => $item['quantity'] ?? 1,
                'unit_price' => $item['price'] ?? 0
            ];

        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>ProGear | Order Details</title>

    <link rel="stylesheet" href="../css/style.css?v=17">

</head>

<body>

<header class="header">

    <div class="logo">
        <a href="../index.html">
            ProGear
        </a>
    </div>

</header>

<section class="order-details-header">

    <div class="order-icon">
        ✓
    </div>

    <h1>Order Details</h1>

</section>

<main class="order-details-page">

    <div class="order-details-card">

        <h2>
            Order #<?= (int)$order['id']; ?>
        </h2>

        <p>
            <strong>Name:</strong>
            <?= e($order['customer_name']); ?>
        </p>

        <p>
            <strong>Email:</strong>
            <?= e($order['email']); ?>
        </p>

        <p>
            <strong>Phone:</strong>
            <?= e($order['phone']); ?>
        </p>

        <p>
            <strong>Delivery Address:</strong>
            <?= e($order['address']); ?>
        </p>

        <p>
            <strong>Order Status:</strong>
            <?= e($order['status']); ?>
        </p>

        <h3>Ordered Items</h3>

        <?php if (!empty($items)): ?>

            <?php foreach ($items as $item): ?>

                <div class="ordered-item">

                    <div>

                        <strong>
                            <?= e($item['product_name']); ?>
                        </strong>

                        <span>
                            Quantity:
                            <?= (int)$item['quantity']; ?>
                        </span>

                    </div>

                    <strong>
                        Rs.
                        <?= number_format(
                            (float)$item['unit_price'],
                            2
                        ); ?>
                    </strong>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p>No product details available for this order.</p>

        <?php endif; ?>

        <p class="order-total">

            Total:
            Rs.
            <?= number_format((float)$order['total'], 2); ?>

        </p>

        <p>

            <strong>Order Date:</strong>
            <?= e($order['created']); ?>

        </p>

        <a href="order-history.php" class="success-btn">
            ← Back to Order History
        </a>

    </div>

</main>

<footer class="footer">

    <p>
        © 2026 ProGear. All Rights Reserved.
    </p>

</footer>

</body>

</html>