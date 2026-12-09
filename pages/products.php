<?php
include "../db.php";

$sql = "SELECT * FROM products";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
</head>

<body>

<h1>Products</h1>

<?php while ($product = $result->fetch_assoc()) { ?>

    <h2><?php echo htmlspecialchars($product["name"]); ?></h2>

    <p><?php echo htmlspecialchars($product["description"]); ?></p>

    <p>Price: Rs. <?php echo htmlspecialchars($product["price"]); ?></p>

    <p>Stock: <?php echo htmlspecialchars($product["stock"]); ?></p>

<?php } ?>

</body>
</html>