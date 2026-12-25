<?php
require_once 'includes/db.php'; require_once 'includes/functions.php';
require_customer();
if (empty($_SESSION['cart'])) { go('cart.php'); }
$error = ''; $items = array(); $total = 0;
$ids = array_map('intval', array_keys($_SESSION['cart']));
$res = mysqli_query($conn, 'SELECT * FROM products WHERE id IN (' . implode(',', $ids) . ')');
while ($p = mysqli_fetch_assoc($res)) { $p['quantity'] = (int)$_SESSION['cart'][$p['id']]; if ($p['quantity'] > (int)$p['stock']) { $p['quantity'] = (int)$p['stock']; } $p['line_total'] = $p['quantity'] * $p['price']; $total += $p['line_total']; $items[] = $p; }
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $customer = trim($_POST['customer_name']); $phone = trim($_POST['phone']); $address = trim($_POST['address']);
    if ($customer == '' || $phone == '' || $address == '') { $error = 'Please complete all delivery details.'; }
    elseif (empty($items) || $total <= 0) { $error = 'Your cart is empty.'; }
    else {
        mysqli_autocommit($conn, FALSE);
        $stmt = mysqli_prepare($conn, "INSERT INTO orders (user_id,customer_name,phone,address,total,status) VALUES (?,?,?,?,?,'Pending')");
        $uid = (int)$_SESSION['user_id']; mysqli_stmt_bind_param($stmt, 'isssd', $uid, $customer, $phone, $address, $total);
        $ok = mysqli_stmt_execute($stmt); $order_id = mysqli_insert_id($conn);
        if ($ok) {
            foreach ($items as $it) {
                $pid = (int)$it['id']; $name = $it['name']; $price = (float)$it['price']; $qty = (int)$it['quantity'];
                $ins = mysqli_prepare($conn, 'INSERT INTO order_items (order_id,product_id,product_name,price,quantity) VALUES (?,?,?,?,?)');
                mysqli_stmt_bind_param($ins, 'iisdi', $order_id, $pid, $name, $price, $qty);
                if (!mysqli_stmt_execute($ins)) { $ok = false; break; }
                $upd = mysqli_prepare($conn, 'UPDATE products SET stock=stock-? WHERE id=? AND stock>=?');
                mysqli_stmt_bind_param($upd, 'iii', $qty, $pid, $qty);
                if (!mysqli_stmt_execute($upd) || mysqli_affected_rows($conn) != 1) { $ok = false; break; }
            }
        }
        if ($ok) { mysqli_commit($conn); $_SESSION['cart'] = array(); $_SESSION['last_order'] = $order_id; go('order-success.php'); }
        else { mysqli_rollback($conn); $error = 'Order could not be placed. Please review stock and try again.'; }
    }
}
$page_title = 'Checkout'; include 'includes/header.php';
?>
<section class="page-intro compact"><span class="eyebrow">ALMOST THERE</span><h1>Delivery <em>details.</em></h1></section>
<div class="checkout-layout"><div class="form-card"><h2>Where should we deliver?</h2><?php if ($error) { ?><div class="alert"><?php echo h($error); ?></div><?php } ?><form method="post"><label>Full name<input name="customer_name" value="<?php echo h(isset($_POST['customer_name']) ? $_POST['customer_name'] : $_SESSION['name']); ?>" required></label><label>Phone number<input name="phone" type="text" required></label><label>Full delivery address<textarea name="address" rows="4" required><?php echo h(isset($_POST['address']) ? $_POST['address'] : ''); ?></textarea></label><div class="payment-note"><b>Payment method</b><span>Cash on Delivery (COD)</span></div><button class="btn full" type="submit">Place order · <?php echo money($total); ?></button></form></div><aside class="summary"><h3>Your order</h3><?php foreach ($items as $it) { ?><div><span><?php echo h($it['name']); ?> × <?php echo (int)$it['quantity']; ?></span><strong><?php echo money($it['line_total']); ?></strong></div><?php } ?><hr><div class="summary-total"><span>Total</span><strong><?php echo money($total); ?></strong></div></aside></div>
<?php include 'includes/footer.php'; ?>
