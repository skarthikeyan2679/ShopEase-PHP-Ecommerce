<?php
require_once '../includes/db.php'; require_once '../includes/functions.php'; require_admin();
$products = mysqli_fetch_assoc(mysqli_query($conn, 'SELECT COUNT(*) AS n FROM products'));
$orders = mysqli_fetch_assoc(mysqli_query($conn, 'SELECT COUNT(*) AS n FROM orders'));
$sales = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(total),0) AS n FROM orders WHERE status!='Cancelled'"));
$page_title = 'Admin dashboard'; include '../includes/header.php';
?>
<section class="page-intro compact"><span class="eyebrow">STORE CONTROL</span><h1>Admin <em>dashboard.</em></h1><p>Welcome, <?php echo h($_SESSION['name']); ?>. Here's your store at a glance.</p></section>
<div class="stats-grid"><div class="stat-card"><span>Total products</span><strong><?php echo (int)$products['n']; ?></strong></div><div class="stat-card"><span>Total orders</span><strong><?php echo (int)$orders['n']; ?></strong></div><div class="stat-card"><span>Order value</span><strong><?php echo money($sales['n']); ?></strong></div></div>
<div class="admin-actions"><a class="admin-action" href="products.php"><span>01</span><b>Manage products</b><small>Add, edit or remove store products →</small></a><a class="admin-action" href="orders.php"><span>02</span><b>Manage orders</b><small>Review customer orders and status →</small></a><a class="admin-action" href="../index.php"><span>03</span><b>View storefront</b><small>Open the customer website →</small></a></div>
<?php include '../includes/footer.php'; ?>
