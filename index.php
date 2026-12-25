<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
$page_title = 'Home';
$result = mysqli_query($conn, 'SELECT * FROM products ORDER BY id DESC LIMIT 4');
include 'includes/header.php';
?>
<section class="hero">
  <div class="hero-copy">
    <span class="pill">THE EVERYDAY STORE</span>
    <h1>Little things.<br><em>Big happiness.</em></h1>
    <p>Discover thoughtful picks for your everyday life. Shop your favourites, all in one place.</p>
    <a class="btn" href="products.php">Explore collection <span>→</span></a>
    <div class="hero-meta"><strong>01</strong><span>Simple shopping, made delightful</span></div>
  </div>
  <div class="hero-visual">
    <div class="hero-image"></div>
    <div class="floating-note"><b>Fresh finds</b><small>Picked for you</small></div>
    <div class="hero-stamp">SHOP<br>BETTER</div>
  </div>
</section>
<section class="trust-row">
  <div><b>01</b><span>Curated products</span></div><div><b>02</b><span>Easy checkout</span></div><div><b>03</b><span>Friendly service</span></div>
</section>
<section class="section">
  <div class="section-head"><div><span class="eyebrow">A FEW GOOD PICKS</span><h2>Popular right now</h2></div><a class="text-link" href="products.php">View all products →</a></div>
  <div class="product-grid">
  <?php while ($p = mysqli_fetch_assoc($result)) { ?>
    <article class="product-card">
      <a href="product.php?id=<?php echo (int)$p['id']; ?>" class="product-image"><img src="<?php echo h($p['image_url']); ?>" alt="<?php echo h($p['name']); ?>" onerror="this.src='https://placehold.co/700x550/f4f1eb/333?text=ShopEase'"><span class="image-tag"><?php echo h($p['category']); ?></span></a>
      <div class="product-details"><a href="product.php?id=<?php echo (int)$p['id']; ?>"><h3><?php echo h($p['name']); ?></h3></a><div class="product-bottom"><strong><?php echo money($p['price']); ?></strong><a class="round-arrow" href="product.php?id=<?php echo (int)$p['id']; ?>">↗</a></div></div>
    </article>
  <?php } ?>
  </div>
</section>
<?php include 'includes/footer.php'; ?>
