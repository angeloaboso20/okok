<?php
include('db_connect.php');
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Lost & Found Portal</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container">
  <h1>Lost & Found Portal</h1>

  <div class="navbar">
    <a href="index.php">🏠 Home</a>
    <a href="submit_post.php">➕ Submit Item</a>
    <a href="contact.php">📩 Contact</a>
    <?php if(isset($_SESSION['username'])): ?>
      <?php if($_SESSION['role'] == 'admin'): ?>
        <a href="admin_dashboard.php">🛠️ Admin Panel</a>
      <?php endif; ?>
      <a href="logout.php">🚪 Logout (<?= htmlspecialchars($_SESSION['username']) ?>)</a>
    <?php else: ?>
      <a href="login.php">🔑 Login</a>
      <a href="register.php">📝 Register</a>
    <?php endif; ?>
  </div>

  <form method="GET" class="search-bar">
    <input type="text" name="q" placeholder="Search item..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
    <select name="filter">
      <option value="">All</option>
      <option value="Lost" <?= ($_GET['filter'] ?? '') === 'Lost' ? 'selected' : '' ?>>Lost</option>
      <option value="Found" <?= ($_GET['filter'] ?? '') === 'Found' ? 'selected' : '' ?>>Found</option>
    </select>
    <button type="submit">🔎 Search</button>
  </form>

  <?php
  $q = mysqli_real_escape_string($conn, $_GET['q'] ?? '');
  $filter = mysqli_real_escape_string($conn, $_GET['filter'] ?? '');

  $query = "SELECT * FROM lost_found WHERE status='approved'";
  if ($q) $query .= " AND (title LIKE '%$q%' OR description LIKE '%$q%')";
  if ($filter) $query .= " AND category='$filter'";
  $query .= " ORDER BY id DESC";

  $result = mysqli_query($conn, $query);

  if (mysqli_num_rows($result) == 0) {
    echo "<p style='text-align:center; color:#777;'>No posts yet.</p>";
  } else {
    while($row = mysqli_fetch_assoc($result)) {
      echo "<div class='post-card'>";
      echo "<h3>" . htmlspecialchars($row['title']) . "</h3>";

      if (!empty($row['image'])) {
        echo "<img src='" . htmlspecialchars($row['image']) . "' alt='item' class='post-img' style='max-width:100%; border-radius:8px; margin-bottom:10px;'>";
      }

      echo "<p>" . nl2br(htmlspecialchars($row['description'])) . "</p>";
      echo "<small>Category: <b>" . htmlspecialchars($row['category']) . "</b></small><br>";
      echo "<span class='status approved'>Approved</span><br><br>";

      // Display Claim Button only for 'Lost' items and if the logged-in user isn't the owner
      if ($row['category'] == 'Lost') {
        if (isset($_SESSION['username'])) {
          $logged_in_user = $_SESSION['username'];

          // Check if the logged-in user is not the owner of this post (so they can claim it)
          if ($row['username'] != $logged_in_user) {
            echo "<a href='claim_item.php?id={$row['id']}' class='modern-btn gradient-btn'>🧾 Claim</a>";
          }
        } else {
          echo "<a href='login.php' class='modern-btn gradient-btn' style='opacity:0.6; cursor:not-allowed;'>🔑 Login to Claim</a>";
        }
      }

      echo "</div>";
    }
  }
  ?>

  <footer>© Lost & Found Portal <?= date("Y") ?></footer>
</div>

</body>
</html>
