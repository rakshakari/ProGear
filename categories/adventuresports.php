<?php
include "../db.php";

$sql = "SELECT * FROM products WHERE category = 'Adventure Sports'";
$result = $conn->query($sql);
?>



<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>ProGear | Adventure Sports</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

    <!-- =========================
         HEADER
    ========================== -->

    <header class="header">

        <div class="logo">
            <a href="../index.html">
                ProGear
            </a>
        </div>

        <div class="header-actions">

            <button
                class="header-btn"
                id="searchBtn"
                title="Search">
                🔍
            </button>

            <a
                href="../pages/profile.php"
                class="header-btn"
                title="Profile">
                👤
            </a>

            <a
                href="../pages/cart.php"
                class="header-btn"
                title="Shopping Cart">
                🛒
            </a>

            <button
                class="header-btn"
                id="menuBtn"
                title="Menu">
                ☰
            </button>

        </div>

    </header>


    <!-- =========================
         SEARCH
    ========================== -->

    <div
        class="search-container"
        id="searchContainer">

        <input
            type="text"
            id="searchInput"
            placeholder="Search sports equipment..."
        >

        <button id="searchSubmit">
            Search
        </button>

    </div>


    <!-- =========================
         MENU DROPDOWN
    ========================== -->

    <div
        class="menu-dropdown"
        id="menuDropdown">

        <h3>Sports Categories</h3>

        <a href="watersports.php">
            Water Sports
        </a>

        <a href="teamsports.php">
            Team Sports
        </a>

        <a href="combatsports.php">
            Combat Sports
        </a>

        <a href="athletics.php">
            Athletics
        </a>

        <a href="wintersports.php">
            Winter Sports
        </a>

        <a href="adventuresports.php">
            Adventure Sports
        </a>

        <a href="cycling.php">
            Cycling Sports
        </a>

        <a href="racquetsports.php">
            Racquet Sports
        </a>

        <hr>

        <a
            href="../pages/login.php"
            class="signin-btn">
            Sign In
        </a>

        <h3>Quick Links</h3>

        <a href="../pages/help.php">
            Help
        </a>

        <a href="../pages/cart.php">
            Cart
        </a>

       <a href="../pages/order-history.php">Order History</a>

    </div>


    <!-- =========================
         PAGE HEADER
    ========================== -->

<section class="category-header">

    <h1>Adventure Sports</h1>

    <p>
        Explore exciting equipment for hiking, climbing, camping and outdoor adventures.
    </p>

</section>


    <!-- =========================
         PRODUCTS
    ========================== -->

    <main class="products-section">




<?php
while ($product = $result->fetch_assoc()) {
?>
    <div class="product-card">

        <img
            src="../images/<?php echo htmlspecialchars($product['image']); ?>"
            alt="<?php echo htmlspecialchars($product['name']); ?>">

        <div class="product-info">

            <h3>
                <?php echo htmlspecialchars($product['name']); ?>
            </h3>

            <p class="price">
                Rs. <?php echo number_format($product['price'], 2); ?>
            </p>

            <p>
                <?php echo htmlspecialchars($product['description']); ?>
            </p>

            <div class="product-buttons">

              <a
    href="../pages/product-details.php?id=<?php echo $product['id']; ?>"
    class="view-btn">
    View Details
</a>

<form action="../routes/add-to-cart.php" method="POST">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

    <input
        type="hidden"
        name="product_id"
        value="<?php echo $product['id']; ?>">

    <button
        type="submit"
        class="cart-btn">
        Add to Cart
    </button>

</form>
            </div>

        </div>

    </div>
<?php
}
?>
</main>

    <!-- =========================
         FOOTER
    ========================== -->

    <footer class="footer">

        <div class="copyright">

            <p>
                © 2026 ProGear. All Rights Reserved.
            </p>

        </div>

    </footer>


    <!-- =========================
         JAVASCRIPT
    ========================== -->

    <script src="../js/script.js"></script>

</body>

</html>