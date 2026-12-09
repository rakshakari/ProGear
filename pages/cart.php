<?php

require_once __DIR__ . '/../db.php';

$userId = require_user();

$stmt = $conn->prepare(
    'SELECT id, product_name, price, quantity, image
     FROM cart
     WHERE user_id = ?
     ORDER BY id DESC'
);

$stmt->bind_param('i', $userId);
$stmt->execute();

$result = $stmt->get_result();

$total = 0;

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ProGear | Shopping Cart</title>

    <link rel="stylesheet" href="../css/style.css?v=18">

</head>

<body>

<!-- HEADER -->

<header class="header">

    <div class="logo">
        <a href="../index.html">ProGear</a>
    </div>

    <div class="header-actions">

        <a href="../index.html" class="header-btn">
            🏠
        </a>

        <a href="cart.php" class="header-btn">
            🛒
        </a>

    </div>

</header>


<!-- CART HEADER -->

<section class="category-header">

    <div class="cart-header">

        <h1>Your Game-Day Gear</h1>

        <p>
            Everything you need, ready for your next move.
        </p>

    </div>

</section>


<!-- CART CONTENT -->

<main class="cart-page">

    <div id="cartResponse"></div>


    <?php if (!empty($_SESSION['cart_error'])): ?>

        <p class="form-error">
            <?= e($_SESSION['cart_error']); ?>
        </p>

        <?php unset($_SESSION['cart_error']); ?>

    <?php endif; ?>


    <?php if (!empty($_SESSION['cart_message'])): ?>

        <p class="form-success">
            <?= e($_SESSION['cart_message']); ?>
        </p>

        <?php unset($_SESSION['cart_message']); ?>

    <?php endif; ?>


    <?php if ($result->num_rows > 0): ?>


        <!-- CART ITEMS -->

        <div id="cartItems">

            <?php while ($item = $result->fetch_assoc()):

                $subtotal = (float)$item['price'] * (int)$item['quantity'];

                $total += $subtotal;

            ?>

                <div class="cart-item"
                     data-cart-id="<?= (int)$item['id']; ?>"
                     data-price="<?= (float)$item['price']; ?>">


                    <img
                        src="../images/<?= e($item['image']); ?>"
                        alt="<?= e($item['product_name']); ?>">


                    <div class="cart-item-info">


                        <h3>
                            <?= e($item['product_name']); ?>
                        </h3>


                        <p class="price">

                            Rs.
                            <?= number_format((float)$item['price'], 2); ?>

                        </p>


                        <p class="quantity">

                            Quantity:

                            <span class="item-quantity">
                                <?= (int)$item['quantity']; ?>
                            </span>

                        </p>


                        <p>

                            Subtotal: Rs.

                            <span class="item-subtotal">
                                <?= number_format($subtotal, 2); ?>
                            </span>

                        </p>


                        <!-- QUANTITY UPDATE FORM -->

                        <form class="ajax-cart-update">

                            <input
                                type="hidden"
                                name="cart_id"
                                value="<?= (int)$item['id']; ?>">

                            <input
                                type="hidden"
                                name="csrf"
                                value="<?= e(csrf_token()); ?>">

                            <input
                                type="hidden"
                                name="action"
                                value="quantity">


                            <input
                                type="number"
                                name="quantity"
                                value="<?= (int)$item['quantity']; ?>"
                                min="1"
                                max="99"
                                required>


                            <button
                                type="submit"
                                class="cart-btn">

                                Update

                            </button>


                            <button
                                type="button"
                                class="cart-btn ajax-remove-cart">

                                Remove

                            </button>

                        </form>


                    </div>

                </div>


            <?php endwhile; ?>

        </div>


        <!-- CART TOTAL -->

        <div class="cart-total" id="cartTotal">

            <h2>

                Total: Rs.

                <span id="grandTotal">
                    <?= number_format($total, 2); ?>
                </span>

            </h2>

        </div>


        <!-- CHECKOUT BUTTON -->

        <div
            id="checkoutSection"
            style="text-align:center;margin:20px;">

            <a href="checkout.php" class="cart-checkout">

                Proceed to Checkout

            </a>

        </div>


    <?php else: ?>


        <div id="emptyCart">

            <p>Your cart is empty.</p>

            <div style="text-align:center;margin:20px;">

                <a href="../index.html" class="cart-checkout">

                    Continue Shopping

                </a>

            </div>

        </div>


    <?php endif; ?>


</main>


<!-- FOOTER -->

<footer class="footer">

    <p>
        © 2026 ProGear. All Rights Reserved.
    </p>

</footer>


<!-- AJAX CART JAVASCRIPT -->

<script>

document.addEventListener("DOMContentLoaded", function () {


    const cartItems = document.getElementById("cartItems");

    const cartResponse = document.getElementById("cartResponse");


    if (!cartItems) {
        return;
    }


    // DISPLAY MESSAGE

    function showMessage(message, success = true) {

        cartResponse.textContent = message;

        cartResponse.className = success
            ? "form-success"
            : "form-error";

    }


    // CALCULATE GRAND TOTAL

    function calculateTotal() {

        let total = 0;

        document.querySelectorAll(".cart-item").forEach(item => {

            const subtotal = parseFloat(
                item.querySelector(".item-subtotal").textContent
            );

            total += subtotal;

        });


        const grandTotal = document.getElementById("grandTotal");

        if (grandTotal) {

            grandTotal.textContent = total.toLocaleString(
                "en-US",
                {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }
            );

        }

    }


    // AJAX QUANTITY UPDATE

    cartItems.addEventListener("submit", function (event) {

        const form = event.target.closest(".ajax-cart-update");

        if (!form) {
            return;
        }

        event.preventDefault();


        const formData = new FormData(form);

        const button = form.querySelector(
            "button[type='submit']"
        );

        const cartItem = form.closest(".cart-item");

        const quantityInput = form.querySelector(
            "input[name='quantity']"
        );


        button.disabled = true;

        button.textContent = "Updating...";


        fetch("../api/cart.php", {

            method: "POST",

            body: formData,

            headers: {
                "X-Requested-With": "XMLHttpRequest",
                "Accept": "application/json"
            }

        })

        .then(response => response.json())

        .then(data => {

            if (!data.success) {

                showMessage(
                    data.error || "Unable to update cart.",
                    false
                );

                return;

            }


            const quantity = parseInt(quantityInput.value);

            const price = parseFloat(
                cartItem.dataset.price
            );


            // UPDATE QUANTITY

            cartItem.querySelector(
                ".item-quantity"
            ).textContent = quantity;


            // UPDATE SUBTOTAL

            const subtotal = price * quantity;

            cartItem.querySelector(
                ".item-subtotal"
            ).textContent = subtotal.toFixed(2);


            // UPDATE GRAND TOTAL

            calculateTotal();


            showMessage(data.message, true);

        })

        .catch(error => {

            console.error(error);

            showMessage(
                "Something went wrong. Please try again.",
                false
            );

        })

        .finally(() => {

            button.disabled = false;

            button.textContent = "Update";

        });

    });



    // AJAX REMOVE ITEM

    cartItems.addEventListener("click", function (event) {

        const button = event.target.closest(".ajax-remove-cart");

        if (!button) {
            return;
        }


        if (!confirm("Are you sure you want to remove this product?")) {
            return;
        }


        const form = button.closest(".ajax-cart-update");

        const cartItem = button.closest(".cart-item");


        const formData = new FormData(form);

        formData.set("action", "remove");


        button.disabled = true;

        button.textContent = "Removing...";


        fetch("../api/cart.php", {

            method: "POST",

            body: formData,

            headers: {
                "X-Requested-With": "XMLHttpRequest",
                "Accept": "application/json"
            }

        })

        .then(response => response.json())

        .then(data => {

            if (!data.success) {

                showMessage(
                    data.error || "Unable to remove product.",
                    false
                );

                return;

            }


            // REMOVE ITEM FROM PAGE

            cartItem.remove();


            // CHECK IF CART IS EMPTY

            if (cartItems.children.length === 0) {

                document.getElementById("cartTotal").remove();

                document.getElementById("checkoutSection").remove();

                cartItems.remove();


                const emptyMessage = document.createElement("div");

                emptyMessage.id = "emptyCart";

                emptyMessage.innerHTML = `
                    <p>Your cart is empty.</p>

                    <div style="text-align:center;margin:20px;">

                        <a href="../index.html" class="cart-checkout">
                            Continue Shopping
                        </a>

                    </div>
                `;

                document.querySelector(".cart-page").appendChild(
                    emptyMessage
                );

            } else {

                calculateTotal();

            }


            showMessage(data.message, true);

        })

        .catch(error => {

            console.error(error);

            showMessage(
                "Something went wrong. Please try again.",
                false
            );

        })

        .finally(() => {

            button.disabled = false;

            button.textContent = "Remove";

        });

    });


});

</script>


</body>

</html>