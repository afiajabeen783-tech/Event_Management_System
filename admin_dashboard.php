<?php
include 'db.php'; // DB connection

session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Stats
$total_users = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM users"))['c'];
$total_events = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM events"))['c'];
$total_bookings = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM bookings"))['c'];
$total_sales = mysqli_fetch_assoc(mysqli_query($conn,"SELECT IFNULL(SUM(e.price),0) as sales FROM bookings b JOIN events e ON b.event_id = e.id"))['sales'];

// Fetch all users for table
$users = mysqli_query($conn,"SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<style>
body {
    margin:0;
    font-family: Arial, sans-serif;
    background: linear-gradient(to right, #0A4D68, #088395);
}

/* Top bar */
.topbar {
    background: orange;
    padding: 15px 20px;
    color: white;
    font-size: 24px;
    font-weight: bold;
    text-align: center;
}

/* Wrap sidebar + main */
.wrap {
    display: flex;
}

/* Sidebar */
.sidebar {
    width: 220px;
    background: #808588; /* same as top bar */
    min-height: calc(100vh - 60px);
    color: white;
    padding-top:20px;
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

/* Stats cards */
.stats {
    display:flex;
    gap:12px;
    margin-bottom:20px;
    flex-wrap: wrap;
}

.stat {
    flex:1;
    background: rgba(255,255,255,0.1);
    padding:20px;
    border-radius:10px;
    text-align:center;
    color:white;
    font-weight:bold;
    position: relative;
}

.stat span {
    display:block;
    font-size:22px;
    margin-top:8px;
}

.stat .btn-detail {
    display:block;
    margin-top:12px;
    padding:6px 10px;
    background: orange;
    color:white;
    text-decoration:none;
    border-radius:6px;
}

.stat .btn-detail:hover {
    background:#ff6b6b;
}

/* Users table */
table {
    width:100%;
    border-collapse: collapse;
    background: rgba(255,255,255,0.1);
    border-radius:8px;
    overflow:hidden;
    margin-top:20px;
}

th, td {
    padding:10px;
    color:white;
    border-bottom:1px solid rgba(255,255,255,0.3);
    text-align:left;
}

th {
    background: rgba(255,165,0,0.3);
}
</style>
</head>
<body>

<div class="topbar">Admin Dashboard</div>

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
        <div class="stats">
            <div class="stat">
                Total Users<span><?=$total_users?></span>
                <a href="admin_manage_users.php" class="btn-detail">Show Details</a>
            </div>
            <div class="stat">
                Events<span><?=$total_events?></span>
                <a href="admin_manage_events.php" class="btn-detail">Show Details</a>
            </div>
            <div class="stat">
                Bookings<span><?=$total_bookings?></span>
                <a href="admin_bookings.php" class="btn-detail">Show Details</a>
            </div>
            <div class="stat">
                Total Sales<span>Rs <?=number_format($total_sales,2)?></span>
            </div>
        </div>

        <h3>All Users</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
            </tr>
            <?php while($u = mysqli_fetch_assoc($users)): ?>
            <tr>
                <td><?=$u['id']?></td>
                <td><?=htmlspecialchars($u['name'])?></td>
                <td><?=htmlspecialchars($u['email'])?></td>
                <td><?=htmlspecialchars($u['role'])?></td>
            </tr>
            <?php endwhile; ?>
        </table>

    </div>
</div>

</body>
</html>
