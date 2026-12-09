<?php

require_once __DIR__ . '/../db.php';

// Ensure the customer is logged in
$user = require_user();

// Retrieve only this customer's orders
$stmt = $conn->prepare(
    "SELECT * FROM orders
     WHERE user_id = ?
     ORDER BY created DESC"
);

$stmt->bind_param("i", $user);
$stmt->execute();

$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ProGear | Order History</title>

    <link rel="stylesheet" href="../css/style.css?v=16">

</head>

<body>

<header class="header">

    <div class="logo">
        <a href="../index.html">ProGear</a>
    </div>

</header>

<section class="category-header order-history-header">

    <h1>📦 Order History</h1>

    <p>View all your previous ProGear orders</p>

</section>

<main class="order-history-page">

<?php if ($result->num_rows > 0): ?>

    <?php while ($order = $result->fetch_assoc()): ?>

        <div class="product-card">

            <div class="product-info">

                <h2>
                    Order #<?= (int)$order['id']; ?>
                </h2>

                <p>
                    Name:
                    <?= e($order['customer_name']); ?>
                </p>

                <p>
                    Email:
                    <?= e($order['email']); ?>
                </p>

                <p>
                    Phone:
                    <?= e($order['phone']); ?>
                </p>

                <p>
                    Address:
                    <?= e($order['address']); ?>
                </p>

                <p>
                    Total:
                    Rs. <?= number_format((float)$order['total'], 2); ?>
                </p>

                <p>
                    Status:
                    <?= e($order['status']); ?>
                </p>

                <a
                    href="order-details.php?id=<?= (int)$order['id']; ?>"
                    class="success-btn">
                    View Order Details
                </a>

            </div>

        </div>

    <?php endwhile; ?>

<?php else: ?>

    <div class="order-empty">

        <h2>📦 No Orders Yet</h2>

        <p>You haven't placed any orders yet.</p>

        <a href="../index.html" class="success-btn">
            Start Shopping
        </a>

    </div>

<?php endif; ?>

</main>

<footer class="footer">

    <p>© 2026 ProGear. All Rights Reserved.</p>

</footer>

</body>
</html>