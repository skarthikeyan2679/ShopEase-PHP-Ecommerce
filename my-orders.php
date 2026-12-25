<?php
require_once 'includes/db.php'; require_once 'includes/functions.php'; require_customer();
$uid = (int)$_SESSION['user_id'];
$stmt = mysqli_prepare($conn, 'SELECT * FROM orders WHERE user_id=? ORDER BY id DESC');
mysqli_stmt_bind_param($stmt, 'i', $uid); mysqli_stmt_execute($stmt); $orders = mysqli_stmt_get_result($stmt);
$page_title = 'My orders'; include 'includes/header.php';
?>
<section class="page-intro compact"><span class="eyebrow">YOUR ACCOUNT</span><h1>My <em>orders.</em></h1></section>
<?php if (mysqli_num_rows($orders) == 0) { ?><div class="empty-state"><h2>No orders yet</h2><p>Your placed orders will appear here.</p><a class="btn" href="products.php">Start shopping</a></div><?php } else { ?>
<div class="table-card"><table><thead><tr><th>Order</th><th>Date</th><th>Total</th><th>Status</th></tr></thead><tbody><?php while ($o = mysqli_fetch_assoc($orders)) { ?><tr><td>#<?php echo (int)$o['id']; ?></td><td><?php echo h($o['created_at']); ?></td><td><?php echo money($o['total']); ?></td><td><span class="status"><?php echo h($o['status']); ?></span></td></tr><?php } ?></tbody></table></div>
<?php } include 'includes/footer.php'; ?>
