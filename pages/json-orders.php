<?php

$jsonFile = "../data/orders.json";

$jsonData = file_get_contents($jsonFile);

$orders = json_decode($jsonData, true);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ProGear | JSON Orders</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<header class="header">

    <div class="logo">
        <a href="../index.html">
            ProGear
        </a>
    </div>

</header>

<section class="category-header">

    <h1>JSON Order Records</h1>

    <p>Orders stored in JSON format</p>

</section>

<main class="products-section">

<?php foreach ($orders as $order): ?>

    <div class="product-card">

        <div class="product-info">

            <h2>
                Order #<?php echo $order['order_id']; ?>
            </h2>

            <p>
                Customer:
                <?php echo htmlspecialchars($order['customer_name']); ?>
            </p>

            <p>
                Email:
                <?php echo htmlspecialchars($order['email']); ?>
            </p>

            <p>
                Phone:
                <?php echo htmlspecialchars($order['phone']); ?>
            </p>

            <p>
                Product:
                <?php echo htmlspecialchars($order['product']); ?>
            </p>

            <p>
                Quantity:
                <?php echo $order['quantity']; ?>
            </p>

            <p>
                Total:
                Rs. <?php echo number_format($order['total'], 2); ?>
            </p>

        </div>

    </div>

<?php endforeach; ?>

</main>

</body>

</html>