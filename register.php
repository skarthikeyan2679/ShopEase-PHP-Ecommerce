<?php
require_once 'includes/db.php'; require_once 'includes/functions.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']); $email = strtolower(trim($_POST['email'])); $pass = $_POST['password'];
    if ($name == '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 6) { $error = 'Enter a name, valid email and password with at least 6 characters.'; }
    else {
        $check = mysqli_prepare($conn, 'SELECT id FROM users WHERE email=?'); mysqli_stmt_bind_param($check, 's', $email); mysqli_stmt_execute($check);
        $found = mysqli_stmt_get_result($check);
        if (mysqli_num_rows($found) > 0) { $error = 'This email is already registered.'; }
        else {
            $hash = hash('sha256', $pass);
            $stmt = mysqli_prepare($conn, "INSERT INTO users (name,email,password_hash,role) VALUES (?,?,?,'customer')");
            mysqli_stmt_bind_param($stmt, 'sss', $name, $email, $hash);
            if (mysqli_stmt_execute($stmt)) { $_SESSION['user_id'] = mysqli_insert_id($conn); $_SESSION['name'] = $name; $_SESSION['role'] = 'customer'; go('index.php'); }
            else { $error = 'Could not create your account. Please try again.'; }
        }
    }
}
$page_title = 'Create account'; include 'includes/header.php';
?>
<div class="auth-wrap"><div class="auth-aside"><span class="eyebrow">WELCOME TO SHOPEASE</span><h2>Your next favourite is just a click away.</h2><p>Create an account to keep track of your orders and enjoy a smoother checkout.</p></div><div class="auth-card"><span class="eyebrow">JOIN THE COMMUNITY</span><h1>Create account</h1><?php if ($error) { ?><div class="alert"><?php echo h($error); ?></div><?php } ?><form method="post"><label>Full name<input type="text" name="name" required></label><label>Email address<input type="email" name="email" required></label><label>Password<input type="password" name="password" minlength="6" required></label><button class="btn full" type="submit">Create account</button></form><p class="auth-switch">Already have an account? <a href="login.php">Login</a></p></div></div>
<?php include 'includes/footer.php'; ?>
