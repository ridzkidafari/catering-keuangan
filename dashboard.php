<?php
session_start();
if (!isset($_SESSION['role'])) {
    header("Location: index.php");
}
?>

<h2>Dashboard</h2>
<p>Selamat datang, <?php echo $_SESSION['nama']; ?></p>

<a href="logout.php">Logout</a>
