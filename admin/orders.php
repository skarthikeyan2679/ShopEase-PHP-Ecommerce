<?php
require_once '../includes/db.php'; require_once '../includes/functions.php'; require_admin();
$allowed=array('Pending','Processing','Shipped','Delivered','Cancelled');
if ($_SERVER['REQUEST_METHOD']=='POST') { $id=(int)$_POST['order_id']; $status=$_POST['status']; if(in_array($status,$allowed)){ $stmt=mysqli_prepare($conn,'UPDATE orders SET status=? WHERE id=?'); mysqli_stmt_bind_param($stmt,'si',$status,$id); mysqli_stmt_execute($stmt); } go('orders.php'); }
$list=mysqli_query($conn,'SELECT * FROM orders ORDER BY id DESC');
$page_title='Manage orders'; include '../includes/header.php';
?>
<section class="page-intro compact"><span class="eyebrow">CUSTOMER ACTIVITY</span><h1>Manage <em>orders.</em></h1></section>
<div class="table-card"><table><thead><tr><th>Order</th><th>Customer</th><th>Phone</th><th>Total</th><th>Delivery address</th><th>Status</th><th>Update</th></tr></thead><tbody><?php if(mysqli_num_rows($list)==0){ ?><tr><td colspan="7">No orders yet.</td></tr><?php } while($o=mysqli_fetch_assoc($list)){ ?><tr><td>#<?php echo (int)$o['id']; ?><br><small><?php echo h($o['created_at']); ?></small></td><td><?php echo h($o['customer_name']); ?></td><td><?php echo h($o['phone']); ?></td><td><?php echo money($o['total']); ?></td><td><?php echo h($o['address']); ?></td><td><span class="status"><?php echo h($o['status']); ?></span></td><td><form method="post" class="status-form"><input type="hidden" name="order_id" value="<?php echo (int)$o['id']; ?>"><select name="status"><?php foreach($allowed as $s){ ?><option <?php echo $o['status']==$s?'selected="selected"':''; ?>><?php echo h($s); ?></option><?php } ?></select><button class="btn btn-small" type="submit">Save</button></form></td></tr><?php } ?></tbody></table></div>
<?php include '../includes/footer.php'; ?>
