<?php
include('db_connect.php');
session_start();
if(!isset($_SESSION['username'])){ header("Location: login.php"); exit(); }

$message = '';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
  $title = mysqli_real_escape_string($conn, $_POST['title']);
  $description = mysqli_real_escape_string($conn, $_POST['description']);
  $category = mysqli_real_escape_string($conn, $_POST['category']);

  // Get logged-in user's ID
  $user_result = mysqli_query($conn, "SELECT id FROM users WHERE username='" . $_SESSION['username'] . "'");
  $user_row = mysqli_fetch_assoc($user_result);
  $user_id = $user_row['id'];

  // File upload
  $target_dir = "uploads/";
  if(!is_dir($target_dir)) mkdir($target_dir);
  $target_file = $target_dir . basename($_FILES["image"]["name"]);
  move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);

  // Insert post with user_id
  $sql = "INSERT INTO lost_found (title, description, category, user_id, image) 
          VALUES ('$title', '$description', '$category', '$user_id', '$target_file')";
  if(mysqli_query($conn, $sql)){
    $message = "✅ Item submitted! Awaiting approval.";
  } else {
    $message = "❌ Error: " . mysqli_error($conn);
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Submit Item</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
  <h1>Submit Lost or Found Item</h1>
  <form method="POST" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Item Title" required>
    <textarea name="description" placeholder="Description" required></textarea>
    <select name="category" required>
      <option value="">Select Category</option>
      <option value="Lost">Lost</option>
      <option value="Found">Found</option>
    </select>
    <input type="file" name="image" accept="image/*">
    <button type="submit">🚀 Submit</button>
    <a href="index.php" class="back-btn">⬅ Back to Home</a>
  </form>
  <p class="message"><?= $message ?></p>
</div>
</body>
</html>
