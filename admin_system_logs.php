<?php
session_start();
include 'db.php'; // Correct inclusion assuming same folder as other admin files

// Access control
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Fetch system logs (latest 500)
$logs = mysqli_query($conn, "SELECT * FROM system_logs ORDER BY id DESC LIMIT 500");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>System Logs</title>
<style>
body {
    margin:0;
    font-family: Arial, sans-serif;
    background: linear-gradient(to right, #0A4D68, #088395);
    color:white;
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

.small {
    font-size:13px;
    color:#d1d5db;
}

</style>
</head>
<body>

<div class="topbar">Admin Dashboard - System Logs</div>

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
            <h2>System Logs</h2>
            <table>
                <tr><th>ID</th><th>User</th><th>Action</th><th>When</th></tr>
                <?php while($l = mysqli_fetch_assoc($logs)): ?>
                    <tr>
                        <td><?=$l['id']?></td>
                        <td><?=htmlspecialchars($l['user'])?></td>
                        <td><?=htmlspecialchars($l['action'])?></td>
                        <td class="small"><?=$l['log_time']?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</div>

</body>
</html>
