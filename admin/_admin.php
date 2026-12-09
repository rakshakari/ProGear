
<?php
require_once __DIR__ . '/../db.php';

require_admin();

function admin_header(string $title): void {

    echo '<!doctype html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>' . e($title) . ' | ProGear Admin</title>
        <link rel="stylesheet" href="admin.css">
    </head>

    <body>

    <header class="top">

        <a class="brand" href="dashboard.php">
            ProGear <span>ADMIN</span>
        </a>

        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="products.php">Products</a>
            <a href="users.php">Users</a>
            <a href="orders.php">Orders</a>
            <a href="faqs.php">FAQs</a>
            <a href="contact-messages.php">Contact Messages</a>

            <form method="post" action="logout.php" style="display:inline">
                <input type="hidden" name="csrf" value="' . e(csrf_token()) . '">
                <button type="submit">Sign out</button>
            </form>

        </nav>

    </header>

    <main class="wrap">
        <h1>' . e($title) . '</h1>';

}

function admin_footer(): void {

    echo '</main></body></html>';

}

function flash_message(): void {

    if (!empty($_SESSION['flash'])) {

        echo '<p class="flash">' . e($_SESSION['flash']) . '</p>';

        unset($_SESSION['flash']);

    }

}