<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = mysqli_prepare($conn, 'SELECT * FROM products WHERE id=?');
mysqli_stmt_bind_param($stmt, 'i', $id); mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt); $p = mysqli_fetch_assoc($res);
if (!$p) { go('products.php'); }
$page_title = $p['name'];
include 'includes/header.php';
?>
<div class="detail-layout"><div class="detail-image"><img src="<?php echo h($p['image_url']); ?>" alt="<?php echo h($p['name']); ?>" onerror="this.src='https://placehold.co/800x700/f4f1eb/333?text=ShopEase'"></div><div class="detail-copy"><span class="eyebrow"><?php echo h($p['category']); ?></span><h1><?php echo h($p['name']); ?></h1><div class="detail-price"><?php echo money($p['price']); ?></div><p><?php echo nl2br(h($p['description'])); ?></p><p class="stock"><?php echo ((int)$p['stock'] > 0) ? '✓ In stock (' . (int)$p['stock'] . ' available)' : 'Currently out of stock'; ?></p>
<form action="cart.php" method="post" class="add-form"><input type="hidden" name="action" value="add"><input type="hidden" name="product_id" value="<?php echo (int)$p['id']; ?>"><label>Quantity <input type="number" name="quantity" value="1" min="1" max="<?php echo max(1,(int)$p['stock']); ?>"></label><button class="btn" type="submit" <?php echo ((int)$p['stock'] < 1) ? 'disabled="disabled"' : ''; ?>>Add to cart</button></form><a class="text-link" href="products.php">← Back to shop</a></div></div>
<?php include 'includes/footer.php'; ?>
