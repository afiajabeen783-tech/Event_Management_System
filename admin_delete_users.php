<?php
// admin_delete_users.php
session_start();
include 'db.php'; // DB connection

// Access control
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Get user ID from URL
if(!isset($_GET['id'])){
    header("Location: admin_manage_users.php");
    exit;
}

$user_id = intval($_GET['id']);

// Prevent deleting admin accounts
$user_query = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($user_query);

if(!$user || $user['role'] === 'admin'){
    // If no user found or user is admin, redirect
    header("Location: admin_manage_users.php");
    exit;
}

// Delete user
mysqli_query($conn, "DELETE FROM users WHERE id='$user_id'");

// Redirect back to manage users
header("Location: admin_manage_users.php");
exit;
?>
