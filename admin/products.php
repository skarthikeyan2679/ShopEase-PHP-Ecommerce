<?php
require_once '../includes/db.php'; require_once '../includes/functions.php'; require_admin();
if (isset($_GET['delete'])) { $id=(int)$_GET['delete']; $stmt=mysqli_prepare($conn,'DELETE FROM products WHERE id=?'); mysqli_stmt_bind_param($stmt,'i',$id); mysqli_stmt_execute($stmt); go('products.php'); }
$editing = null;
if (isset($_GET['edit'])) { $id=(int)$_GET['edit']; $stmt=mysqli_prepare($conn,'SELECT * FROM products WHERE id=?'); mysqli_stmt_bind_param($stmt,'i',$id); mysqli_stmt_execute($stmt); $editing=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)); }
$error='';
if ($_SERVER['REQUEST_METHOD']=='POST') {
    $id=(int)$_POST['id']; $name=trim($_POST['name']); $category=trim($_POST['category']); $description=trim($_POST['description']); $price=(float)$_POST['price']; $image=trim($_POST['image_url']); $stock=(int)$_POST['stock'];
    if ($name=='' || $category=='' || $price<0 || $stock<0) { $error='Please enter valid product details.'; }
    elseif ($id>0) { $stmt=mysqli_prepare($conn,'UPDATE products SET name=?,category=?,description=?,price=?,image_url=?,stock=? WHERE id=?'); mysqli_stmt_bind_param($stmt,'sssdsii',$name,$category,$description,$price,$image,$stock,$id); }
    else { $stmt=mysqli_prepare($conn,'INSERT INTO products (name,category,description,price,image_url,stock) VALUES (?,?,?,?,?,?)'); mysqli_stmt_bind_param($stmt,'sssdsi',$name,$category,$description,$price,$image,$stock); }
    if (!$error) { if (mysqli_stmt_execute($stmt)) go('products.php'); else $error='Could not save product.'; }
}
$list=mysqli_query($conn,'SELECT * FROM products ORDER BY id DESC');
$page_title='Manage products'; include '../includes/header.php';
?>
<section class="page-intro compact"><span class="eyebrow">STORE INVENTORY</span><h1>Manage <em>products.</em></h1></section>
<div class="admin-split"><div class="form-card"><h2><?php echo $editing?'Edit product':'Add a product'; ?></h2><?php if($error){ ?><div class="alert"><?php echo h($error); ?></div><?php } ?><form method="post"><input type="hidden" name="id" value="<?php echo $editing?(int)$editing['id']:0; ?>"><label>Product name<input name="name" required value="<?php echo $editing?h($editing['name']):''; ?>"></label><label>Category<input name="category" required value="<?php echo $editing?h($editing['category']):''; ?>"></label><label>Description<textarea name="description" rows="3"><?php echo $editing?h($editing['description']):''; ?></textarea></label><label>Price (₹)<input type="number" step="0.01" min="0" name="price" required value="<?php echo $editing?h($editing['price']):''; ?>"></label><label>Image URL<input name="image_url" value="<?php echo $editing?h($editing['image_url']):''; ?>"></label><label>Stock quantity<input type="number" min="0" name="stock" required value="<?php echo $editing?(int)$editing['stock']:0; ?>"></label><button class="btn full" type="submit">Save product</button><?php if($editing){ ?><a class="text-link" href="products.php">Cancel edit</a><?php } ?></form></div>
<div class="table-card"><h2>Products</h2><table><thead><tr><th>Product</th><th>Price</th><th>Stock</th><th>Actions</th></tr></thead><tbody><?php while($p=mysqli_fetch_assoc($list)){ ?><tr><td><?php echo h($p['name']); ?></td><td><?php echo money($p['price']); ?></td><td><?php echo (int)$p['stock']; ?></td><td><a href="products.php?edit=<?php echo (int)$p['id']; ?>">Edit</a> · <a onclick="return confirm('Delete this product?')" href="products.php?delete=<?php echo (int)$p['id']; ?>">Delete</a></td></tr><?php } ?></tbody></table></div></div>
<?php include '../includes/footer.php'; ?>
