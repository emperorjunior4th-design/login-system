<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location:index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
</head>

<body style="background:#111;color:white;text-align:center;font-family:Arial;">

    <h1>Welcome <?php echo $_SESSION['user']; ?> 🎉</h1>

    <a href="logout.php" style="color:gold;">Logout</a>

</body>

</html>