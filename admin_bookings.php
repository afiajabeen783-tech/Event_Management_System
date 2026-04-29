<?php
session_start();
include 'db.php'; // Correct inclusion, same folder

// Access control
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Fetch all bookings with user and event info
$bookings = mysqli_query($conn, "SELECT b.*, u.name as user_name, e.title as event_title, e.price
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN events e ON b.event_id = e.id
    ORDER BY b.id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Bookings</title>
<style>
body {
    margin:0;
    font-family: Arial, sans-serif;
    background: linear-gradient(to right, #0A4D68, #088395);
    color: white;
}

/* Topbar */
.topbar {
    background: orange;
    padding: 15px 20px;
    text-align: center;
    font-size: 24px;
    font-weight: bold;
}

/* Wrap sidebar + main */
.wrap {
    display:flex;
}

/* Sidebar */
.sidebar {
    width: 220px;
    background: #808588;
    padding:20px;
    min-height: calc(100vh - 60px);
}

.sidebar a {
    display:block;
    color:white;
    text-decoration:none;
    padding:12px 20px;
    margin-bottom:5px;
    border-radius:6px;
}

.sidebar a:hover {
    background: linear-gradient(to right, #0A4D68, #088395);
}

/* Main content */
.main {
    flex:1;
    padding:20px;
}

/* Card */
.card {
    background: rgba(255,255,255,0.1);
    padding:20px;
    border-radius:10px;
}

/* Table */
table {
    width:100%;
    border-collapse: collapse;
    margin-top:15px;
}

th, td {
    padding:10px;
    border-bottom:1px solid rgba(255,255,255,0.3);
}

th {
    background: rgba(255,165,0,0.3);
}

/* Buttons */
.btn {
    padding:6px 10px;
    border-radius:6px;
    text-decoration:none;
    background: orange;
    color:white;
    margin-right:5px;
}

.btn:hover {
    background:#ff6b6b;
}
</style>
</head>
<body>

<div class="topbar">Admin Dashboard - Bookings</div>

<div class="wrap">
    <div class="sidebar">
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="admin_manage_users.php">User Management</a>
        <a href="admin_manage_events.php">Events Management</a>
        <a href="admin_bookings.php">Bookings</a>
        <a href="admin_system_logs.php">System Logs</a>
        <a href="admin_import_export.php">Import / Export SQL</a>
        <a href="admin_index_management.php">Index Management</a>
    </div>

    <div class="main">
        <div class="card">
            <h2>Bookings</h2>
            <table>
                <tr><th>ID</th><th>User</th><th>Event</th><th>Price</th><th>Booked At</th></tr>
                <?php while($b = mysqli_fetch_assoc($bookings)): ?>
                    <tr>
                        <td><?=$b['id']?></td>
                        <td><?=htmlspecialchars($b['user_name'])?></td>
                        <td><?=htmlspecialchars($b['event_title'])?></td>
                        <td>Rs <?=number_format($b['price'],2)?></td>
                        <td><?=$b['booking_date']?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</div>

</body>
</html>
