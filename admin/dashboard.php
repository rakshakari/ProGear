<?php
require_once __DIR__.'/_admin.php';
$users=(int)$conn->query('SELECT COUNT(*) n FROM users')->fetch_assoc()['n'];
$products=(int)$conn->query('SELECT COUNT(*) n FROM products')->fetch_assoc()['n'];
$orders=(int)$conn->query('SELECT COUNT(*) n FROM orders')->fetch_assoc()['n'];
$revenue=(float)$conn->query("SELECT COALESCE(SUM(total),0) n FROM orders WHERE status<>'Cancelled'")->fetch_assoc()['n'];
admin_header('Dashboard');
echo '<div class="grid"><section class="card"><div class="muted">Customers</div><div class="metric">'.$users.'</div></section><section class="card"><div class="muted">Products</div><div class="metric">'.$products.'</div></section><section class="card"><div class="muted">Orders</div><div class="metric">'.$orders.'</div></section><section class="card"><div class="muted">Order value</div><div class="metric">Rs. '.number_format($revenue,2).'</div></section></div>';
admin_footer();