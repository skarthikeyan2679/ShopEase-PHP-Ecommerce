<?php
if (session_id() == '') {
    session_start();
}
function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function logged_in() {
    return isset($_SESSION['user_id']);
}
function admin_user() {
    return logged_in() && isset($_SESSION['role']) && $_SESSION['role'] == 'admin';
}
function cart_total_items() {
    $count = 0;
    if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $qty) { $count += (int)$qty; }
    }
    return $count;
}
function money($amount) {
    return '₹' . number_format((float)$amount, 2);
}
function go($url) {
    header('Location: ' . $url);
    exit;
}
function require_customer() {
    if (!logged_in()) { go('login.php'); }
}
function require_admin() {
    if (!admin_user()) { go('../login.php'); }
}
?>
