<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
$page_title = 'Shop';
$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';
$sql = "SELECT * FROM products WHERE name LIKE ? AND category LIKE ? ORDER BY id DESC";
$stmt = mysqli_prepare($conn, $sql);
$like = '%' . $q . '%'; $catlike = $category == '' ? '%' : $category;
mysqli_stmt_bind_param($stmt, 'ss', $like, $catlike);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
include 'includes/header.php';
?>
<section class="page-intro"><span class="eyebrow">THE SHOP</span><h1>Find something <em>lovely.</em></h1><p>Browse the collection and find a new everyday favourite.</p></section>
<form class="search-bar" method="get" action="products.php"><input type="text" name="q" placeholder="Search products..." value="<?php echo h($q); ?>"><select name="category"><option value="">All categories</option><?php
$cats = mysqli_query($conn, 'SELECT DISTINCT category FROM products ORDER BY category');
while ($c = mysqli_fetch_assoc($cats)) { $selected = ($category == $c['category']) ? 'selected="selected"' : ''; echo '<option value="' . h($c['category']) . '" ' . $selected . '>' . h($c['category']) . '</option>'; }
?></select><button class="btn" type="submit">Search</button></form>
<div class="product-grid">
<?php if (mysqli_num_rows($result) == 0) { ?><div class="empty-state"><h3>No products found</h3><p>Try another search.</p></div><?php } ?>
<?php while ($p = mysqli_fetch_assoc($result)) { ?>
<article class="product-card"><a href="product.php?id=<?php echo (int)$p['id']; ?>" class="product-image"><img src="<?php echo h($p['image_url']); ?>" alt="<?php echo h($p['name']); ?>" onerror="this.src='https://placehold.co/700x550/f4f1eb/333?text=ShopEase'"><span class="image-tag"><?php echo h($p['category']); ?></span></a><div class="product-details"><a href="product.php?id=<?php echo (int)$p['id']; ?>"><h3><?php echo h($p['name']); ?></h3></a><div class="product-bottom"><strong><?php echo money($p['price']); ?></strong><a class="round-arrow" href="product.php?id=<?php echo (int)$p['id']; ?>">↗</a></div></div></article>
<?php } ?>
</div>
<?php include 'includes/footer.php'; ?>
