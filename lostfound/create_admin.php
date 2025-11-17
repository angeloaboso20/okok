<?php
include('db_connect.php');

// === CONFIGURE ADMIN ACCOUNT HERE ===
$admin_user = 'admin';
$admin_plain = '123'; // change this if you want another password

// Hash the password
$hashed = password_hash($admin_plain, PASSWORD_DEFAULT);

// Check if user table has a role column
$check_column = $conn->query("SHOW COLUMNS FROM users LIKE 'role'");
if ($check_column->num_rows > 0) {
    $sql = "INSERT INTO users (username, password, role)
            VALUES ('$admin_user', '$hashed', 'admin')
            ON DUPLICATE KEY UPDATE password='$hashed', role='admin'";
} else {
    $sql = "INSERT INTO users (username, password)
            VALUES ('$admin_user', '$hashed')
            ON DUPLICATE KEY UPDATE password='$hashed'";
}

if (mysqli_query($conn, $sql)) {
    echo "<h2>✅ Admin account created or updated successfully!</h2>";
    echo "<p><b>Username:</b> {$admin_user}</p>";
    echo "<p><b>Password:</b> {$admin_plain}</p>";
    echo "<p>👉 Now go to <a href='login.php'>login.php</a> and sign in.</p>";
    echo "<p>⚠️ After successful login, <b>DELETE this file (create_admin.php)</b> for security.</p>";
} else {
    echo "❌ Error: " . mysqli_error($conn);
}
?>
