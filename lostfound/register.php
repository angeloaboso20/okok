<?php
include('db_connect.php');
session_start();

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = mysqli_real_escape_string($conn, $_POST['username']);
  $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

  $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
  if (mysqli_num_rows($check) > 0) {
    $message = "❌ Username already exists!";
  } else {
    $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', 'user')";
    if (mysqli_query($conn, $sql)) {
      $message = "✅ Registration successful! You can now login.";
    } else {
      $message = "Error: " . mysqli_error($conn);
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register - Lost & Found Portal</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
  <h1>Create an Account</h1>
  <form method="POST">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">📝 Register</button>
    
  </form>

  <p>Already have an account?</p>
<a href="login.php" class="modern-btn neon-btn">Login Here</a>
  <p class="message"><?= $message ?></p>
</div>
</body>
</html>
