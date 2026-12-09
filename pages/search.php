<?php
include "../db.php";

$search = $_GET['search'] ?? '';
$search = $conn->real_escape_string($search);

$result = $conn->query(
    "SELECT * FROM products
     WHERE name LIKE '%$search%'
     OR description LIKE '%$search%'
     OR category LIKE '%$search%'"
);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    

    <link rel="stylesheet" href="../css/style.css?v=10">
</head>

<body>

    <h1 class="search-title">Search Results</h1>

    <div class="search-products">

        <?php if ($result->num_rows > 0): ?>

            <?php while ($product = $result->fetch_assoc()): ?>

                <div class="search-card">

                    <img
                        src="../images/<?php echo htmlspecialchars($product['image']); ?>"
                        alt="<?php echo htmlspecialchars($product['name']); ?>"
                    >

                    <h2>
                        <?php echo htmlspecialchars($product['name']); ?>
                    </h2>

                    <p>
                        <?php echo htmlspecialchars($product['description']); ?>
                    </p>

                    <h3>
                        Rs. <?php echo number_format($product['price'], 2); ?>
                    </h3>

                    <a
                        href="product-details.php?id=<?php echo $product['id']; ?>"
                        class="view-btn"
                    >
                        View Details
                    </a>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <p>No products found.</p>

        <?php endif; ?>

    </div>


    
</body>
</html>

