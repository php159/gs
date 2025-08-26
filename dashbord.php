<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
?>

<h1>Welcome, <?php echo $user['name']; ?>!</h1>
<p>Your membership level: <strong><?php echo $user['membership']; ?></strong></p>

<a href="logout.php">Logout</a>
