<?php
include('db_connect.php');
session_start();
if($_SESSION['role'] != 'admin'){ header("Location: index.php"); exit(); }

$id = $_GET['id'];
$status = $_GET['status'];
mysqli_query($conn, "UPDATE lost_found SET status='$status' WHERE id=$id");
header("Location: admin_dashboard.php");
?>
