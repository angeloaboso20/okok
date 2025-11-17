<?php
include('db_connect.php');
session_start();

// Restrict access to admin only
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: index.php");
    exit();
}

// Check if required parameters exist
if (!isset($_GET['id']) || !isset($_GET['status'])) {
    header("Location: admin_dashboard.php");
    exit();
}

$id = intval($_GET['id']);
$status = $_GET['status'];

// Update claim status
mysqli_query($conn, "UPDATE claims SET status='$status' WHERE id=$id");

if ($status === 'approved') {
    // Get the item_id from this claim
    $claim_result = mysqli_query($conn, "SELECT item_id FROM claims WHERE id=$id");
    $claim = mysqli_fetch_assoc($claim_result);
    $item_id = $claim['item_id'];

    // Delete the claimed post
    mysqli_query($conn, "DELETE FROM lost_found WHERE id=$item_id");
}

header("Location: admin_dashboard.php");
exit();
?>
