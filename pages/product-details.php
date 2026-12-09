<?php
include "../db.php";

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$result = $conn->query("SELECT * FROM products WHERE id = $id");

if ($result->num_rows == 0) {
    die("Product not found.");
}

$product = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo htmlspecialchars($product['name']); ?> | ProGear</title>

    <link rel="stylesheet" href="../css/style.css?v=11">
</head>

<body>

    <main class="product-details">

        <div class="product-image">
            <img
                src="../images/<?php echo htmlspecialchars($product['image']); ?>"
                alt="<?php echo htmlspecialchars($product['name']); ?>"
            >
        </div>

        <div class="product-info">

            <h1>
                <?php echo htmlspecialchars($product['name']); ?>
            </h1>

            <p>
                <?php echo htmlspecialchars($product['description']); ?>
            </p>

            <h2>
                Rs. <?php echo number_format($product['price'], 2); ?>
            </h2>

            <p>
                Stock: <?php echo $product['stock']; ?>
            </p>

            <form action="../routes/add-to-cart.php" method="POST">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

    <input
        type="hidden"
        name="product_id"
        value="<?php echo $product['id']; ?>"
    >

    <button type="submit">
        Add to Cart
    </button>

</form>
        </div>

    </main>

</body>
</html>