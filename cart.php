<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
if (!isset($_SESSION['cart'])) { $_SESSION['cart'] = array(); }
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    $id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    if ($action == 'add' && $id > 0) {
        $qty = isset($_POST['quantity']) ? max(1,(int)$_POST['quantity']) : 1;
        $stmt = mysqli_prepare($conn, 'SELECT stock FROM products WHERE id=?');
        mysqli_stmt_bind_param($stmt, 'i', $id); mysqli_stmt_execute($stmt);
        $r = mysqli_stmt_get_result($stmt); $prod = mysqli_fetch_assoc($r);
        if ($prod && (int)$prod['stock'] > 0) {
            $old = isset($_SESSION['cart'][$id]) ? (int)$_SESSION['cart'][$id] : 0;
            $_SESSION['cart'][$id] = min((int)$prod['stock'], $old + $qty);
        }
    } elseif ($action == 'update' && isset($_POST['quantities'])) {
        foreach ($_POST['quantities'] as $pid => $qty) {
            $pid = (int)$pid; $qty = (int)$qty;
            if ($qty <= 0) { unset($_SESSION['cart'][$pid]); }
            else {
                $stmt = mysqli_prepare($conn, 'SELECT stock FROM products WHERE id=?');
                mysqli_stmt_bind_param($stmt, 'i', $pid); mysqli_stmt_execute($stmt);
                $r = mysqli_stmt_get_result($stmt); $prod = mysqli_fetch_assoc($r);
                if ($prod) { $_SESSION['cart'][$pid] = min($qty, (int)$prod['stock']); }
            }
        }
    } elseif ($action == 'remove' && $id > 0) { unset($_SESSION['cart'][$id]); }
    go('cart.php');
}
$page_title = 'Your cart';
$items = array(); $total = 0;
if (!empty($_SESSION['cart'])) {
    $ids = array_map('intval', array_keys($_SESSION['cart']));
    $idlist = implode(',', $ids);
    $res = mysqli_query($conn, "SELECT * FROM products WHERE id IN ($idlist)");
    while ($p = mysqli_fetch_assoc($res)) { $p['quantity'] = (int)$_SESSION['cart'][$p['id']]; $p['line_total'] = $p['quantity'] * $p['price']; $total += $p['line_total']; $items[] = $p; }
}
include 'includes/header.php';
?>
<section class="page-intro compact"><span class="eyebrow">YOUR BAG</span><h1>Shopping <em>cart.</em></h1></section>
<?php if (empty($items)) { ?><div class="empty-state"><div class="empty-icon">♡</div><h2>Your cart is waiting</h2><p>Add something you love from our collection.</p><a class="btn" href="products.php">Continue shopping</a></div><?php } else { ?>
<div class="cart-layout"><form method="post" action="cart.php" class="cart-items"><input type="hidden" name="action" value="update">
<?php foreach ($items as $item) { ?><div class="cart-row"><img src="<?php echo h($item['image_url']); ?>" alt=""><div class="cart-product"><h3><?php echo h($item['name']); ?></h3><small><?php echo money($item['price']); ?> each</small><button class="remove-link" type="submit" form="remove-<?php echo (int)$item['id']; ?>">Remove</button></div><input class="qty-input" type="number" name="quantities[<?php echo (int)$item['id']; ?>]" min="0" max="<?php echo (int)$item['stock']; ?>" value="<?php echo (int)$item['quantity']; ?>"><strong><?php echo money($item['line_total']); ?></strong></div><?php } ?>
<button class="btn btn-light" type="submit">Update cart</button></form><aside class="summary"><h3>Order summary</h3><div><span>Subtotal</span><strong><?php echo money($total); ?></strong></div><div><span>Delivery</span><strong>Free</strong></div><hr><div class="summary-total"><span>Total</span><strong><?php echo money($total); ?></strong></div><a class="btn full" href="checkout.php">Continue to checkout</a></aside></div>
<?php foreach ($items as $item) { ?><form id="remove-<?php echo (int)$item['id']; ?>" method="post" action="cart.php"><input type="hidden" name="action" value="remove"><input type="hidden" name="product_id" value="<?php echo (int)$item['id']; ?>"></form><?php } ?>
<?php } include 'includes/footer.php'; ?>
