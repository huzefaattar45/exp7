<?php
session_start();

if(!isset($_SESSION['user'])){
    header("location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container dashboard">

<h2>Welcome <?php echo $_SESSION['user']; ?></h2>

<a href="logout.php" class="logout-btn">Logout</a>

</div>

</body>
</html>