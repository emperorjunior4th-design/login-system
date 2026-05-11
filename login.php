<?php
session_start();

$conn = new mysqli("localhost", "root", "", "login_system");

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE username='$username'";

$result = $conn->query($sql);

if ($result->num_rows > 0) {

    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {

        $_SESSION['user'] = $username;

        header("Location: dashboard.php");
        exit();

    } else {

        echo "Wrong Password ❌";
    }

} else {

    echo "User Not Found ❌";
}

$conn->close();
?>