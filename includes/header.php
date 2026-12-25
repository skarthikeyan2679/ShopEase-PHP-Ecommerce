<?php
require_once dirname(__FILE__) . '/functions.php';
$in_admin = (strpos($_SERVER['PHP_SELF'], '/admin/') !== false);
$prefix = $in_admin ? '../' : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo isset($page_title) ? h($page_title) . ' | ' : ''; ?>ShopEase</title>
<link rel="stylesheet" href="<?php echo $prefix; ?>assets/style.css">
</head>
<body>
<header class="topbar">
  <div class="nav-wrap">
    <a class="logo" href="<?php echo $prefix; ?>index.php">shop<span>ease.</span></a>
    <nav class="nav-links">
      <a href="<?php echo $prefix; ?>index.php">Home</a>
      <a href="<?php echo $prefix; ?>products.php">Shop</a>
      <a href="<?php echo $prefix; ?>cart.php">Cart <span class="cart-count"><?php echo cart_total_items(); ?></span></a>
      <?php if (logged_in()) { ?>
        <a href="<?php echo $prefix; ?>my-orders.php">My Orders</a>
        <?php if (admin_user()) { ?><a href="<?php echo $prefix; ?>admin/dashboard.php">Admin</a><?php } ?>
        <a class="nav-login" href="<?php echo $prefix; ?>logout.php">Logout</a>
      <?php } else { ?>
        <a href="<?php echo $prefix; ?>login.php">Login</a>
        <a class="nav-button" href="<?php echo $prefix; ?>register.php">Create account</a>
      <?php } ?>
    </nav>
  </div>
</header>
<main class="main-wrap">
