<?php
include('db_connect.php');
session_start();

// Restrict access to admin only
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
  header("Location: index.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
  <h1>📋 Admin Dashboard</h1>

  <div class="navbar">
    <a href="index.php">🏠 Home</a>
    <a href="logout.php">🚪 Logout</a>
  </div>

  <!-- Lost & Found Posts Table -->
  <table>
    <tr>
      <th>Title</th>
      <th>User</th>
      <th>Category</th>
      <th>Status</th>
      <th>Action</th>
    </tr>

    <?php
    // Get all posts
    $result = mysqli_query($conn, "SELECT * FROM lost_found ORDER BY id DESC");

    while($row = mysqli_fetch_assoc($result)){
      $statusClass = ucfirst(strtolower($row['status'])); // e.g., "Approved"
      
      echo "<tr>";
      echo "<td>{$row['title']}</td>";
      echo "<td>{$row['username']}</td>";
      echo "<td>{$row['category']}</td>";
      echo "<td><span class='status {$statusClass}'>{$row['status']}</span></td>";
      echo "<td>
              <a href='approve_post.php?id={$row['id']}&status=Approved' class='action' style='color:green;font-weight:bold;'>Approve</a> |
              <a href='approve_post.php?id={$row['id']}&status=Rejected' class='action' style='color:red;font-weight:bold;'>Reject</a>
            </td>";
      echo "</tr>";
    }
    ?>
  </table>

  <!-- Claim Requests Section -->
  <h2>📨 Claim Requests</h2>
  <table>
    <tr>
      <th>Item ID</th>
      <th>User</th>
      <th>Message</th>
      <th>Verification</th> <!-- Step 3: New Column -->
      <th>Status</th>
      <th>Action</th>
    </tr>

    <?php
    $claim_result = mysqli_query($conn, "SELECT * FROM claims ORDER BY id DESC");
    while ($claim = mysqli_fetch_assoc($claim_result)) {
      echo "<tr>";
      echo "<td>{$claim['item_id']}</td>";
      echo "<td>{$claim['username']}</td>";
      echo "<td>{$claim['message']}</td>";
      echo "<td>" . nl2br(htmlspecialchars($claim['verification'])) . "</td>"; // Step 3
      echo "<td><span class='status {$claim['status']}'>{$claim['status']}</span></td>";
      echo "<td>
              <a href='approve_claim.php?id={$claim['id']}&status=approved' class='action' style='color:green;'>Approve</a> |
              <a href='approve_claim.php?id={$claim['id']}&status=rejected' class='action' style='color:red;'>Reject</a>
            </td>";
      echo "</tr>";
    }
    ?>
  </table>

  <footer>
    <p>Lost & Found Portal © <?= date('Y'); ?> | Admin Control Panel</p>
  </footer>
</div>
</body>
</html>
