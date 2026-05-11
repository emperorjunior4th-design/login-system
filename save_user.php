<?php

$conn = new mysqli("localhost", "root", "", "login_system");

$username = $_POST['username'];
$password = $_POST['password'];

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users(username,password)
VALUES('$username','$hashed_password')";

if ($conn->query($sql) === TRUE) {

    echo "Registration Successful ✅";

} else {

    echo "Error";

}

$conn->close();

?>