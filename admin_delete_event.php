<?php
// admin_delete_event.php
session_start();
include 'db.php'; // Correct inclusion, same folder

// Access control
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: admin_manage_events.php");
    exit;
}

// Delete the event
mysqli_query($conn, "DELETE FROM events WHERE id = $id");

// Log the deletion
mysqli_query($conn, "INSERT INTO system_logs (user, action) VALUES ('{$_SESSION['user']['name']}', 'Deleted event id: $id')");

// Redirect back to events management
header("Location: admin_manage_events.php");
exit;
