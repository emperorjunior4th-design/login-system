<!DOCTYPE html>
<html>

<head>
  <title>Login</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>

  <div class="box">

    <h1>Login</h1>

    <form action="login.php" method="POST">

      <label>Username</label>
      <input type="text" name="username" required>

      <label>Password</label>
      <input type="password" name="password" required>

      <button type="submit">Login</button>

    </form>

    <br>

    <a href="register.php">Create Account</a>

  </div>

</body>

</html>