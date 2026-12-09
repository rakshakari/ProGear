<?php
require_once __DIR__ . '/_admin.php';

$statuses = ['Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled'];

// Update order status
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    $id = (int)($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? '';

    if ($id > 0 && in_array($status, $statuses, true)) {
        $s = $conn->prepare('UPDATE orders SET status = ? WHERE id = ?');
        $s->bind_param('si', $status, $id);
        $s->execute();

        $_SESSION['flash'] = $s->affected_rows >= 0
            ? 'Order status updated.'
            : 'Unable to update order.';
    } else {
        $_SESSION['flash'] = 'Invalid order ID or status.';
    }

    header('Location: orders.php');
    exit;
}

// Search orders
$q = trim($_GET['q'] ?? '');
$like = '%' . $q . '%';

$s = $conn->prepare(
    'SELECT id, customer_name, email, total, status, created
     FROM orders
     WHERE customer_name LIKE ? OR email LIKE ?
     ORDER BY id DESC'
);

$s->bind_param('ss', $like, $like);
$s->execute();
$rows = $s->get_result();

admin_header('Order Management');
flash_message();

echo '<section class="panel">';

echo '<form method="get" class="inline">
        <input name="q" placeholder="Search orders" value="' . e($q) . '">
        <button type="submit">Search</button>
      </form>';

echo '<table>
        <tr>
            <th>Order</th>
            <th>Customer</th>
            <th>Total</th>
            <th>Order Items</th>
            <th>Status</th>
            <th>Update</th>
        </tr>';

while ($r = $rows->fetch_assoc()) {

    $orderId = (int)$r['id'];

    // Get products belonging to this order
    $itemStmt = $conn->prepare(
        'SELECT product_name, quantity, unit_price
         FROM order_items
         WHERE order_id = ?'
    );

    $itemStmt->bind_param('i', $orderId);
    $itemStmt->execute();

    $items = $itemStmt->get_result();

    $itemHtml = '';

    while ($item = $items->fetch_assoc()) {
        $itemHtml .= e($item['product_name'])
            . ' x ' . (int)$item['quantity']
            . '<br>Rs. ' . number_format((float)$item['unit_price'], 2)
            . '<br><br>';
    }

    if ($itemHtml === '') {
        $itemHtml = 'Legacy order — item details unavailable';
    }

    echo '<tr>';

    echo '<td>#' . $orderId . '<br>' . e($r['created']) . '</td>';

    echo '<td>' . e($r['customer_name'])
        . '<br>' . e($r['email']) . '</td>';

    echo '<td>Rs. ' . number_format((float)$r['total'], 2) . '</td>';

    echo '<td>' . $itemHtml . '</td>';

    echo '<td>' . e($r['status']) . '</td>';

    echo '<td>
            <form method="post">
                <input type="hidden" name="csrf" value="' . e(csrf_token()) . '">
                <input type="hidden" name="id" value="' . $orderId . '">

                <select name="status">';

    foreach ($statuses as $st) {
        $selected = ($r['status'] === $st) ? 'selected' : '';

        echo '<option value="' . e($st) . '" ' . $selected . '>'
            . e($st) . '</option>';
    }

    echo '      </select>
                <button type="submit">Update</button>
            </form>
          </td>';

    echo '</tr>';
}

echo '</table>';
echo '</section>';

admin_footer();