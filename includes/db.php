<?php
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'shopease';

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if (!$conn) {
    die('Database connection failed. Import database.sql and check includes/db.php. Error: ' . mysqli_connect_error());
}
mysqli_set_charset($conn, 'utf8');
?>
