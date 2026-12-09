<?php
require_once __DIR__ . '/../db.php';

$result = $conn->query("SELECT * FROM products WHERE category = 'Winter Sports'");
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ProGear | Winter Sports</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <!-- =========================
         HEADER
    ========================== -->

    <header class="header">

        <div class="logo">
            <a href="../index.html">ProGear</a>
        </div>

        <div class="header-actions">

            <!-- Search -->
            <button
                class="header-btn"
                id="searchBtn"
                title="Search">
                🔍
            </button>

            <!-- Profile -->
            <a
                href="../pages/profile.php"
                class="header-btn"
                title="Profile">
                👤
            </a>

            <!-- Cart -->
            <a
                href="../pages/cart.php"
                class="header-btn"
                title="Shopping Cart">
                🛒
            </a>

            <!-- Menu -->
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

        <!-- Sign In -->

        <a
            href="../pages/login.html"
            class="signin-btn">
            Sign In
        </a>

        <!-- Quick Links -->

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

    <h1>Winter Sports</h1>

    <p>
        Explore quality equipment for hockey, curling, skiing and other winter sports.
    </p>

</section>


    </section>


    <!-- =========================
         WINTER SPORTS PRODUCTS
    ========================== -->

    <main class="products-section">

<?php while ($product = $result->fetch_assoc()): ?>

    <div class="product-card">

        <img
            src="../images/<?php echo htmlspecialchars($product['image']); ?>"
            alt="<?php echo htmlspecialchars($product['name']); ?>"
        >

        <div class="product-info">

            <h3>
                <?php echo htmlspecialchars($product['name']); ?>
            </h3>

            <p>
                <?php echo htmlspecialchars($product['description']); ?>
            </p>

            <div class="price">
                Rs. <?php echo number_format($product['price'], 2); ?>
            </div>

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

<?php endwhile; ?>
      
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