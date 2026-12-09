<?php

require_once __DIR__ . '/../db.php';

// Only logged-in customers can track orders
$user = require_user();

$order = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = filter_var(
        $_POST['order_id'] ?? null,
        FILTER_VALIDATE_INT
    );

    if ($id && $id > 0) {

        // Retrieve only the logged-in customer's order
        $stmt = $conn->prepare(
            "SELECT id, customer_name, total, status, created
             FROM orders
             WHERE id = ? AND user_id = ?"
        );

        $stmt->bind_param("ii", $id, $user);
        $stmt->execute();

        $order = $stmt->get_result()->fetch_assoc();

        if (!$order) {
            $error = 'No matching order was found.';
        }

    } else {

        $error = 'Enter a valid order number.';

    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Track Order | ProGear</title>

    <link rel="stylesheet" href="../css/style.css?v=17">

</head>

<body>

<header class="header">

    <div class="logo">
        <a href="../index.html">ProGear</a>
    </div>

</header>

<section class="category-header">

    <h1>Track Your Order</h1>

    <p>Check the current status of your ProGear order.</p>

</section>

<main class="checkout-page">

    <div class="product-card">

        <form method="POST">

            <label for="order_id">
                Order Number
            </label>

            <input
                type="number"
                id="order_id"
                name="order_id"
                min="1"
                required
                placeholder="Enter your order number"
            >

            <button type="submit">
                Track Order
            </button>

        </form>

        <?php if ($error): ?>

            <p>
                <?= e($error); ?>
            </p>

        <?php endif; ?>

        <?php if ($order): ?>

            <h2>
                Order #<?= (int)$order['id']; ?>
            </h2>

            <p>
                <strong>Customer:</strong>
                <?= e($order['customer_name']); ?>
            </p>

            <p>
                <strong>Order Status:</strong>
                <?= e($order['status']); ?>
            </p>

            <p>
                <strong>Total:</strong>
                Rs. <?= number_format(
                    (float)$order['total'],
                    2
                ); ?>
            </p>

            <p>
                <strong>Order Date:</strong>
                <?= e($order['created']); ?>
            </p>

            <a
                href="order-details.php?id=<?= (int)$order['id']; ?>"
                class="success-btn">

                View Order Details

            </a>

        <?php endif; ?>

    </div>

</main>

<footer class="footer">

    <p>
        © 2026 ProGear. All Rights Reserved.
    </p>

</footer>

</body>
</html>