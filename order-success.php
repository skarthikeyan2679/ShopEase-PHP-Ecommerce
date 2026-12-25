<?php
require_once 'includes/functions.php'; require_customer();
$page_title = 'Order placed'; include 'includes/header.php';
?>
<div class="empty-state success-state"><div class="success-mark">✓</div><span class="eyebrow">ORDER CONFIRMED</span><h1>Thank you for shopping!</h1><p>Your order has been placed successfully. You can follow its progress in My Orders.</p><a class="btn" href="my-orders.php">View my orders</a></div>
<?php include 'includes/footer.php'; ?>
