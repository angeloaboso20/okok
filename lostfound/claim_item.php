<?php
include('db_connect.php');
session_start();

if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit();
}

$item_id = $_GET['id'] ?? null;
if (!$item_id) {
  echo "Invalid item ID.";
  exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $username = $_SESSION['username'];
  $location = mysqli_real_escape_string($conn, $_POST['location']);
  $description = mysqli_real_escape_string($conn, $_POST['description']);
  $unique_features = mysqli_real_escape_string($conn, $_POST['unique_features']);
  
  // Optional: photo evidence
  $photo_path = NULL;
  if (isset($_FILES['photo']) && $_FILES['photo']['name'] != '') {
    $target_dir = "claim_uploads/";
    if (!is_dir($target_dir)) mkdir($target_dir);
    $photo_path = $target_dir . basename($_FILES["photo"]["name"]);
    move_uploaded_file($_FILES["photo"]["tmp_name"], $photo_path);
  }

  // Prevent duplicate claims
  $check_claim = mysqli_query($conn, "SELECT * FROM claims WHERE item_id='$item_id' AND username='$username'");
  if (mysqli_num_rows($check_claim) > 0) {
    echo "<script>alert('You have already claimed this item!'); window.location='index.php';</script>";
    exit();
  }

  // Insert claim into database
  $sql = "INSERT INTO claims (item_id, username, message, verification, status, photo)
          VALUES ('$item_id', '$username', 'Pending', CONCAT('Location: $location\nDescription: $description\nFeatures: $unique_features'), 'pending', '$photo_path')";
  
  if (mysqli_query($conn, $sql)) {
    echo "<script>alert('✅ Claim submitted! Waiting for admin approval.'); window.location='index.php';</script>";
  } else {
    echo "Error: " . mysqli_error($conn);
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Claim Lost Item</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
  <h1>🧾 Claim Lost Item</h1>
  <form method="POST" enctype="multipart/form-data">
    <textarea name="location" rows="2" placeholder="Where/when did you lose this item?" required></textarea>
    <textarea name="description" rows="3" placeholder="Describe your item in detail" required></textarea>
    <textarea name="unique_features" rows="2" placeholder="Any unique identifiers (serial number, color, brand, etc.)" required></textarea>
    <label>Photo evidence (optional):</label>
    <input type="file" name="photo" accept="image/*">
    <div class="form-footer">
      <a href="index.php" class="back-btn">⬅ Back</a>
      <button type="submit" class="submit-btn">Submit Claim</button>
    </div>
  </form>
</div>
</body>
</html>
