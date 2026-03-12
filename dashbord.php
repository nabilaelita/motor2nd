<?php
include 'check_login.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>
    <h1>Selamat datang, <?php echo $_SESSION['username']; ?>!</h1>
    <!-- Konten halaman -->
    <a href="logout.php">Logout</a>
</body>
</html>
