<?php
require_once 'includes/db.php'; require_once 'includes/functions.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = strtolower(trim($_POST['email'])); $hash = hash('sha256', $_POST['password']);
    $stmt = mysqli_prepare($conn, 'SELECT id,name,email,password_hash,role FROM users WHERE email=? AND password_hash=?');
    mysqli_stmt_bind_param($stmt, 'ss', $email, $hash); mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt); $user = mysqli_fetch_assoc($result);
    if ($user) { $_SESSION['user_id'] = $user['id']; $_SESSION['name'] = $user['name']; $_SESSION['role'] = $user['role']; go($user['role'] == 'admin' ? 'admin/dashboard.php' : 'index.php'); }
    else { $error = 'Email or password is incorrect.'; }
}
$page_title = 'Login'; include 'includes/header.php';
?>
<div class="auth-wrap"><div class="auth-aside"><span class="eyebrow">GOOD TO SEE YOU</span><h2>Welcome back to the easy side of shopping.</h2><p>Sign in to manage your orders and keep exploring.</p></div><div class="auth-card"><span class="eyebrow">YOUR ACCOUNT</span><h1>Login</h1><?php if ($error) { ?><div class="alert"><?php echo h($error); ?></div><?php } ?><form method="post"><label>Email address<input type="email" name="email" required></label><label>Password<input type="password" name="password" required></label><button class="btn full" type="submit">Login to ShopEase</button></form><p class="auth-switch">New to ShopEase? <a href="register.php">Create an account</a></p><p class="hint">Demo admin: admin@shopease.local / admin123</p></div></div>
<?php include 'includes/footer.php'; ?>
