<?php
// reset_admin_pass.php — run once to change admin password, then delete
include('db_connect.php');

$username = 'admin';       // admin username to update
$new_plain = 'newPassword123'; // the new password you want

$hashed = password_hash($new_plain, PASSWORD_DEFAULT);

// If you have a role column and want to ensure updating only an admin:
$sql = "UPDATE users SET password='$hashed' WHERE username='$username' /* AND role='admin' */";

if (mysqli_query($conn, $sql)) {
  echo "Password for {$username} updated to: {$new_plain}. Delete this file now.";
} else {
  echo "Error: " . mysqli_error($conn);
}
?>
